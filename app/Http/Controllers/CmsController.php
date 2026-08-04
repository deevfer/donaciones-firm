<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationAmountOption;
use App\Models\PaymentTransaction;
use App\Models\RecurrenceOption;
use App\Models\User;
use App\Services\DonationNotificationService;
use App\Support\AppSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CmsController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) {
            return redirect()->route('cms.dashboard');
        }

        return view('cms.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Las credenciales no coinciden.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('cms.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cms.login');
    }

    public function dashboard(Request $request)
    {
        $visibleStatuses = ['paid', 'pending_bank_transfer'];
        $displayTimezone = config('app.display_timezone', 'America/Guatemala');
        $storageTimezone = config('app.timezone', 'UTC');
        $displayNow = now($displayTimezone);
        $toStorageTimezone = fn ($date) => $date->copy()->timezone($storageTimezone);
        $today = $toStorageTimezone($displayNow->copy()->startOfDay());
        $week = $toStorageTimezone($displayNow->copy()->startOfWeek());
        $month = $toStorageTimezone($displayNow->copy()->startOfMonth());
        $chartRange = $request->query('grafico', 'last_7');
        $chartRanges = [
            'last_7' => 'Última semana',
            'last_30' => 'Último mes',
            'last_90' => 'Últimos 3 meses',
            'year' => 'Este año',
        ];

        if (! array_key_exists($chartRange, $chartRanges)) {
            $chartRange = 'last_7';
        }

        $chartStartLocal = match ($chartRange) {
            'last_30' => $displayNow->copy()->subDays(29)->startOfDay(),
            'last_90' => $displayNow->copy()->subDays(89)->startOfDay(),
            'year' => $displayNow->copy()->startOfYear(),
            default => $displayNow->copy()->subDays(6)->startOfDay(),
        };
        $chartStart = $toStorageTimezone($chartStartLocal);
        $chartEnd = $toStorageTimezone($displayNow->copy()->endOfDay());
        $donationScope = fn ($query) => $query
            ->whereNotNull('amount')
            ->where('amount', '>', 0)
            ->whereIn('status', $visibleStatuses);
        $incomeProviders = ['cybersource', 'cybersource_secure_acceptance', 'cybersource_recurring'];
        $incomeScope = fn ($query) => $query
            ->whereNotNull('payment_transactions.amount')
            ->where('payment_transactions.amount', '>', 0)
            ->where(function ($query) use ($incomeProviders) {
                $query
                    ->where(function ($query) use ($incomeProviders) {
                        $query
                            ->where('payment_transactions.status', 'approved')
                            ->whereIn('payment_transactions.provider', $incomeProviders);
                    })
                    ->orWhere(function ($query) {
                        $query
                            ->where('payment_transactions.provider', 'cms_manual_status')
                            ->where('payment_transactions.status', 'paid')
                            ->whereExists(function ($subquery) {
                                $subquery
                                    ->selectRaw('1')
                                    ->from('donations as income_donations')
                                    ->whereColumn('income_donations.id', 'payment_transactions.donation_id')
                                    ->where('income_donations.status', 'paid');
                            })
                            ->whereExists(function ($subquery) {
                                $subquery
                                    ->selectRaw('1')
                                    ->from('payment_transactions as bank_transactions')
                                    ->whereColumn('bank_transactions.donation_id', 'payment_transactions.donation_id')
                                    ->where('bank_transactions.provider', 'bank_transfer');
                            })
                            ->whereNotExists(function ($subquery) {
                                $subquery
                                    ->selectRaw('1')
                                    ->from('payment_transactions as newer_manual_transactions')
                                    ->whereColumn('newer_manual_transactions.donation_id', 'payment_transactions.donation_id')
                                    ->where('newer_manual_transactions.provider', 'cms_manual_status')
                                    ->where('newer_manual_transactions.status', 'paid')
                                    ->whereColumn('newer_manual_transactions.id', '>', 'payment_transactions.id');
                            });
                    });
            });

        $totalToday = PaymentTransaction::query()->tap($incomeScope)->where('processed_at', '>=', $today)->sum('payment_transactions.amount');
        $totalWeek = PaymentTransaction::query()->tap($incomeScope)->where('processed_at', '>=', $week)->sum('payment_transactions.amount');
        $totalMonth = PaymentTransaction::query()->tap($incomeScope)->where('processed_at', '>=', $month)->sum('payment_transactions.amount');
        $totalDonations = Donation::query()->tap($donationScope)->count();
        $recurringCount = Donation::query()->tap($donationScope)->where('donation_type', 'monthly')->count();
        $recurringRetryCount = Donation::query()
            ->where('donation_type', 'monthly')
            ->whereIn('recurring_status', ['retrying', 'tokenization_failed'])
            ->count();
        $bankPending = Donation::query()->where('status', 'pending_bank_transfer')->count();

        $dailyRows = PaymentTransaction::query()
            ->tap($incomeScope)
            ->whereBetween('processed_at', [$chartStart, $chartEnd])
            ->get(['amount', 'processed_at', 'created_at'])
            ->groupBy(fn (PaymentTransaction $transaction): string => ($transaction->processed_at ?: $transaction->created_at)->copy()->timezone($displayTimezone)->toDateString())
            ->map(fn ($items): float => (float) $items->sum('amount'));

        $chartDays = (int) max(1, $chartStartLocal->diffInDays($displayNow) + 1);
        $dailyDonations = collect(range(0, $chartDays - 1))->map(function (int $dayIndex) use ($dailyRows, $chartStartLocal) {
            $date = $chartStartLocal->copy()->addDays($dayIndex);

            return [
                'label' => $date->format('d/m'),
                'total' => (float) ($dailyRows[$date->toDateString()] ?? 0),
            ];
        });

        $maxDaily = max(1, $dailyDonations->max('total'));
        $chartTotal = $dailyDonations->sum('total');
        $chartAverage = $chartTotal / max(1, $dailyDonations->count());
        $chartAverageHeight = max(4, min(96, ($chartAverage / $maxDaily) * 100));
        $chartLabelStep = max(1, (int) ceil($dailyDonations->count() / 7));
        $chartBars = $dailyDonations->values()->map(function (array $row) use ($maxDaily) {
            return array_merge($row, [
                'height' => max(4, (($row['total'] / $maxDaily) * 100)),
                'is_peak' => $row['total'] > 0 && $row['total'] >= $maxDaily,
            ]);
        });

        $latestDonations = Donation::query()
            ->tap($donationScope)
            ->latest()
            ->limit(8)
            ->get();

        $topDonors = PaymentTransaction::query()
            ->join('donations', 'donations.id', '=', 'payment_transactions.donation_id')
            ->selectRaw("TRIM(CONCAT(COALESCE(donations.first_name, ''), ' ', COALESCE(donations.first_last_name, ''), ' ', COALESCE(donations.second_last_name, ''))) as donor_name, donations.email, SUM(payment_transactions.amount) as total")
            ->tap($incomeScope)
            ->groupBy('donor_name', 'donations.email')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $recentActivities = PaymentTransaction::query()
            ->with('donation')
            ->where('provider', '!=', 'cybersource_tokenization')
            ->where('amount', '>', 0)
            ->latest()
            ->limit(30)
            ->get();

        return view('cms.dashboard', [
            'totalToday' => $totalToday,
            'totalWeek' => $totalWeek,
            'totalMonth' => $totalMonth,
            'totalDonations' => $totalDonations,
            'recurringCount' => $recurringCount,
            'recurringRetryCount' => $recurringRetryCount,
            'bankPending' => $bankPending,
            'chartBars' => $chartBars,
            'chartRanges' => $chartRanges,
            'chartRange' => $chartRange,
            'chartTotal' => $chartTotal,
            'chartAverage' => $chartAverage,
            'chartAverageHeight' => $chartAverageHeight,
            'chartLabelStep' => $chartLabelStep,
            'latestDonations' => $latestDonations,
            'topDonors' => $topDonors,
            'recentActivities' => $recentActivities,
        ]);
    }

    public function donations(Request $request)
    {
        $search = trim((string) $request->query('buscar'));
        $status = $request->query('estado');

        $donations = Donation::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subquery) use ($search) {
                    $subquery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('first_last_name', 'like', "%{$search}%")
                        ->orWhere('second_last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nit', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(filled($status), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('cms.donations.index', [
            'donations' => $donations,
            'search' => $search,
            'status' => $status,
            'statusOptions' => $this->donationStatusOptions(),
        ]);
    }

    public function customDonations()
    {
        return view('cms.custom-donations.index', [
            'donations' => Donation::query()
                ->whereNotNull('custom_token')
                ->latest()
                ->paginate(10),
            'statusOptions' => $this->donationStatusOptions(),
        ]);
    }

    public function customDonationCreate()
    {
        return view('cms.custom-donations.form', [
            'donation' => new Donation([
                'donation_type' => 'single',
                'billing_department' => 'Guatemala',
                'city' => 'Guatemala',
                'postal_code' => '01001',
            ]),
            'mode' => 'create',
            'recurrenceMonths' => range(1, 60),
        ]);
    }

    public function customDonationStore(Request $request)
    {
        $data = $this->customDonationValidatedData($request);

        do {
            $token = Str::random(48);
        } while (Donation::query()->where('custom_token', $token)->exists());

        $donation = Donation::query()->create([
            'session_id' => 'custom-' . $token,
            'custom_token' => $token,
            'custom_created_by' => Auth::id(),
            'status' => 'pending_payment',
            'current_step' => 3,
            'submitted_at' => now(),
        ] + $this->customDonationPayload($data));

        return redirect()
            ->route('cms.custom-donations')
            ->with('cms_notice', 'Donación personalizada creada. Ya puedes compartir el enlace único: ' . route('donations.custom.link', $donation->custom_token));
    }

    public function customDonationEdit(Donation $donation)
    {
        $this->ensureCustomDonation($donation);

        return view('cms.custom-donations.form', [
            'donation' => $donation,
            'mode' => 'edit',
            'recurrenceMonths' => range(1, 60),
        ]);
    }

    public function customDonationUpdate(Request $request, Donation $donation)
    {
        $this->ensureCustomDonation($donation);

        $donation->forceFill($this->customDonationPayload($this->customDonationValidatedData($request)))->save();

        return redirect()
            ->route('cms.custom-donations')
            ->with('cms_notice', 'Donación personalizada actualizada. El link único se mantiene igual.');
    }

    public function customDonationDestroy(Donation $donation)
    {
        $this->ensureCustomDonation($donation);

        if ($donation->transactions()->exists()) {
            $donation->forceFill([
                'custom_token' => null,
                'custom_created_by' => null,
            ])->save();

            return redirect()
                ->route('cms.custom-donations')
                ->with('cms_notice', 'Formulario personalizado eliminado. La donación y sus transacciones se conservaron en el historial.');
        }

        $donation->delete();

        return redirect()
            ->route('cms.custom-donations')
            ->with('cms_notice', 'Formulario personalizado eliminado correctamente.');
    }

    public function donationShow(Donation $donation)
    {
        $donation->load(['transactions' => fn ($query) => $query->latest()]);

        return view('cms.donations.show', [
            'donation' => $donation,
            'statusOptions' => $this->donationStatusOptions(),
            'recurringSchedule' => $this->recurringSchedule($donation),
        ]);
    }

    public function donationStatusUpdate(Request $request, Donation $donation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->donationStatusOptions()))],
        ]);

        $previousStatus = $donation->status;
        $donation->forceFill([
            'status' => $data['status'],
            'submitted_at' => $donation->submitted_at ?: now(),
        ])->save();

        PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cms_manual_status',
            'environment' => 'manual',
            'status' => $data['status'],
            'decision' => 'MANUAL_STATUS_UPDATE',
            'transaction_id' => null,
            'reference_code' => 'CMS-' . $donation->id . '-' . now()->format('YmdHis'),
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Estado actualizado manualmente por ' . Auth::user()->email . ': ' . $previousStatus . ' -> ' . $data['status'],
            'request_payload' => [
                'previous_status' => $previousStatus,
                'new_status' => $data['status'],
                'user_id' => Auth::id(),
            ],
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        return back()->with('cms_notice', 'Estado de la donación actualizado correctamente.');
    }

    public function donationRecurringCancel(Donation $donation)
    {
        if ($donation->donation_type !== 'monthly') {
            return back()->withErrors(['recurrencia' => 'Esta donación no tiene una recurrencia mensual para cancelar.']);
        }

        if ($donation->recurring_status === 'cancelled') {
            return back()->with('cms_notice', 'La recurrencia ya estaba cancelada.');
        }

        $previousStatus = $donation->recurring_status ?: 'Sin agenda';

        $donation->forceFill([
            'recurring_status' => 'cancelled',
            'next_recurring_charge_at' => null,
            'recurring_retry_at' => null,
            'recurring_last_error' => null,
        ])->save();

        PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cms_recurring_cancel',
            'environment' => 'manual',
            'status' => 'cancelled',
            'decision' => 'MANUAL_RECURRING_CANCEL',
            'transaction_id' => null,
            'reference_code' => 'CAN-' . $donation->id . '-' . now()->format('YmdHis'),
            'amount' => 0,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Recurrencia cancelada manualmente por ' . Auth::user()->email . '. Estado anterior: ' . $previousStatus,
            'request_payload' => [
                'previous_recurring_status' => $previousStatus,
                'new_recurring_status' => 'cancelled',
                'user_id' => Auth::id(),
            ],
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        return back()->with('cms_notice', 'Recurrencia cancelada. Esta donación ya no tendrá cobros automáticos.');
    }

    public function users()
    {
        $this->requireAdmin();

        return view('cms.users.index', [
            'users' => User::query()->latest()->paginate(12),
        ]);
    }

    public function userCreate()
    {
        $this->requireAdmin();

        return view('cms.users.form', [
            'user' => new User(['role' => 'user']),
            'mode' => 'create',
        ]);
    }

    public function userStore(Request $request)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', 'in:admin,user'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create($data);

        return redirect()->route('cms.users')->with('cms_notice', 'Usuario creado correctamente.');
    }

    public function userEdit(User $user)
    {
        $this->requireAdmin();

        return view('cms.users.form', [
            'user' => $user,
            'mode' => 'edit',
        ]);
    }

    public function userUpdate(Request $request, User $user)
    {
        $this->requireAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', 'in:admin,user'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'No puedes quitarte el rol admin a ti mismo.']);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('cms.users')->with('cms_notice', 'Usuario actualizado correctamente.');
    }

    public function userDestroy(User $user)
    {
        $this->requireAdmin();

        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'No puedes eliminar tu propio usuario.']);
        }

        $user->delete();

        return redirect()->route('cms.users')->with('cms_notice', 'Usuario eliminado correctamente.');
    }

    public function amountOptions()
    {
        return view('cms.amount-options.index', [
            'amountOptions' => DonationAmountOption::ordered()->paginate(10),
        ]);
    }

    public function amountOptionEdit(DonationAmountOption $donationAmountOption)
    {
        return view('cms.amount-options.form', [
            'amountOption' => $donationAmountOption,
        ]);
    }

    public function amountOptionUpdate(Request $request, DonationAmountOption $donationAmountOption)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'impact_text' => ['required', 'string', 'max:180'],
            'icon' => ['nullable', 'file', 'mimes:png,svg', 'max:256'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $iconPath = $donationAmountOption->icon_path;

        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $extension = strtolower($file->getClientOriginalExtension() ?: 'svg');
            $filename = $donationAmountOption->key.'-'.Str::random(8).'.'.$extension;

            $file->move(public_path('uploads/donation-amount-icons'), $filename);
            $iconPath = '/uploads/donation-amount-icons/'.$filename;
        }

        $donationAmountOption->forceFill([
            'amount' => $data['amount'],
            'label' => DonationAmountOption::labelFromAmount($data['amount']),
            'impact_text' => $data['impact_text'],
            'icon_path' => $iconPath,
            'sort_order' => $data['sort_order'],
        ])->save();

        return redirect()->route('cms.amount-options')->with('cms_notice', 'Monto predefinido actualizado correctamente.');
    }

    public function recurrences()
    {
        return view('cms.recurrences.index', [
            'recurrences' => RecurrenceOption::ordered()->paginate(12),
        ]);
    }

    public function recurrenceCreate()
    {
        return view('cms.recurrences.form', [
            'recurrence' => new RecurrenceOption(),
            'mode' => 'create',
        ]);
    }

    public function recurrenceStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'interval_count' => ['required', 'integer', 'min:1', 'max:10080'],
            'interval_unit' => ['required', 'in:months,minutes'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        RecurrenceOption::query()->create([
            'key' => $this->uniqueRecurrenceKey($data['name']),
            'name' => $data['name'],
            'months' => $data['months'] ?? null,
            'interval_count' => $data['interval_count'],
            'interval_unit' => $data['interval_unit'],
            'is_protected' => false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('cms.recurrences')->with('cms_notice', 'Recurrencia creada correctamente.');
    }

    public function recurrenceEdit(RecurrenceOption $recurrenceOption)
    {
        return view('cms.recurrences.form', [
            'recurrence' => $recurrenceOption,
            'mode' => 'edit',
        ]);
    }

    public function recurrenceUpdate(Request $request, RecurrenceOption $recurrenceOption)
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
        ];

        if (! $recurrenceOption->is_protected) {
            $rules['months'] = ['nullable', 'integer', 'min:1', 'max:120'];
            $rules['interval_count'] = ['required', 'integer', 'min:1', 'max:10080'];
            $rules['interval_unit'] = ['required', 'in:months,minutes'];
            $rules['sort_order'] = ['nullable', 'integer', 'min:0', 'max:999'];
        }

        $data = $request->validate($rules);

        $recurrenceOption->forceFill([
            'name' => $data['name'],
            'months' => $recurrenceOption->is_protected ? $recurrenceOption->months : ($data['months'] ?? null),
            'interval_count' => $recurrenceOption->is_protected ? $recurrenceOption->interval_count : $data['interval_count'],
            'interval_unit' => $recurrenceOption->is_protected ? $recurrenceOption->interval_unit : $data['interval_unit'],
            'sort_order' => $recurrenceOption->is_protected ? $recurrenceOption->sort_order : ($data['sort_order'] ?? 0),
        ])->save();

        return redirect()->route('cms.recurrences')->with('cms_notice', 'Recurrencia actualizada correctamente.');
    }

    public function recurrenceDestroy(RecurrenceOption $recurrenceOption)
    {
        if ($recurrenceOption->is_protected) {
            return back()->withErrors(['recurrence' => 'La recurrencia Hasta cancelar no se puede eliminar.']);
        }

        $recurrenceOption->delete();

        return redirect()->route('cms.recurrences')->with('cms_notice', 'Recurrencia eliminada correctamente.');
    }

    public function settings()
    {
        return view('cms.settings', [
            'isAdmin' => Auth::user()->isAdmin(),
            'settings' => $this->settingsForView(),
            'bank' => AppSettings::bankTransferInstructions(),
        ]);
    }

    public function settingsUpdate(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'bank_name' => ['required', 'string', 'max:190'],
            'bank_account_type' => ['required', 'string', 'max:120'],
            'bank_account_number' => ['required', 'string', 'max:120'],
            'bank_account_name' => ['required', 'string', 'max:190'],
            'bank_currency' => ['required', 'string', 'size:3'],
            'bank_reference' => ['required', 'string', 'max:190'],
        ];

        if ($user->isAdmin()) {
            $rules = array_merge($rules, [
                'cybersource_environment' => ['required', 'in:test,production'],
                'cybersource_checkout_flow' => ['required', 'in:unified_checkout,flex,secure_acceptance'],
                'cybersource_currency' => ['required', 'string', 'size:3'],
                'cybersource_locale' => ['required', 'string', 'max:12'],
                'cybersource_target_origin' => ['nullable', 'url', 'max:255'],
                'cybersource_payment_endpoint' => ['required', 'string', 'max:190'],
                'cybersource_token_field' => ['required', 'in:token_information,fluid_data'],
                'cybersource_flex_library_url' => ['required', 'url', 'max:255'],
                'cybersource_unified_checkout_library_url' => ['required', 'url', 'max:255'],
            ]);

            foreach (['test', 'production'] as $environment) {
                $rules["{$environment}_merchant_id"] = ['nullable', 'string', 'max:190'];
                $rules["{$environment}_api_key_id"] = ['nullable', 'string', 'max:190'];
                $rules["{$environment}_shared_secret_key"] = ['nullable', 'string'];
                $rules["{$environment}_host"] = ['required', 'string', 'max:190'];
                $rules["{$environment}_profile_id"] = ['nullable', 'string', 'max:190'];
                $rules["{$environment}_access_key"] = ['nullable', 'string', 'max:190'];
                $rules["{$environment}_secret_key"] = ['nullable', 'string'];
                $rules["{$environment}_secure_acceptance_endpoint"] = ['required', 'url', 'max:255'];
            }
        }

        $data = $request->validate($rules);

        AppSettings::set('bank.name', $data['bank_name']);
        AppSettings::set('bank.account_type', $data['bank_account_type']);
        AppSettings::set('bank.account_number', $data['bank_account_number']);
        AppSettings::set('bank.account_name', $data['bank_account_name']);
        AppSettings::set('bank.currency', strtoupper($data['bank_currency']));
        AppSettings::set('bank.reference', $data['bank_reference']);

        if ($user->isAdmin()) {
            AppSettings::set('cybersource.environment', $data['cybersource_environment']);
            AppSettings::set('cybersource.checkout_flow', $data['cybersource_checkout_flow']);
            AppSettings::set('cybersource.currency', strtoupper($data['cybersource_currency']));
            AppSettings::set('cybersource.locale', $data['cybersource_locale']);
            AppSettings::set('cybersource.target_origin', $data['cybersource_target_origin'] ?? '');
            AppSettings::set('cybersource.payment_endpoint', $data['cybersource_payment_endpoint']);
            AppSettings::set('cybersource.token_field', $data['cybersource_token_field']);
            AppSettings::set('cybersource.flex_library_url', $data['cybersource_flex_library_url']);
            AppSettings::set('cybersource.unified_checkout_library_url', $data['cybersource_unified_checkout_library_url']);

            foreach (['test', 'production'] as $environment) {
                AppSettings::set("cybersource.{$environment}.merchant_id", $data["{$environment}_merchant_id"] ?? '');
                AppSettings::set("cybersource.{$environment}.api_key_id", $data["{$environment}_api_key_id"] ?? '');
                AppSettings::set("cybersource.{$environment}.host", $data["{$environment}_host"]);
                AppSettings::set("cybersource.{$environment}.profile_id", $data["{$environment}_profile_id"] ?? '');
                AppSettings::set("cybersource.{$environment}.access_key", $data["{$environment}_access_key"] ?? '');
                AppSettings::set("cybersource.{$environment}.secure_acceptance_endpoint", $data["{$environment}_secure_acceptance_endpoint"]);

                foreach (['shared_secret_key', 'secret_key'] as $secretField) {
                    $inputKey = "{$environment}_{$secretField}";
                    if (filled($data[$inputKey] ?? null)) {
                        AppSettings::set("cybersource.{$environment}.{$secretField}", $data[$inputKey]);
                    }
                }
            }
        }

        return redirect()->route('cms.settings')->with('cms_notice', 'Configuración guardada correctamente.');
    }

    private function settingsForView(): array
    {
        $settings = [
            'environment' => AppSettings::environment(),
            'checkout_flow' => AppSettings::checkoutFlow(),
            'currency' => AppSettings::currency(),
            'locale' => AppSettings::locale(),
            'target_origin' => AppSettings::targetOrigin(),
            'payment_endpoint' => AppSettings::paymentEndpoint(),
            'token_field' => AppSettings::tokenField(),
            'flex_library_url' => AppSettings::flexLibraryUrl(),
            'unified_checkout_library_url' => AppSettings::unifiedCheckoutLibraryUrl(),
        ];

        foreach (['test', 'production'] as $environment) {
            $rest = AppSettings::cybersourceCredentials($environment);
            $secure = AppSettings::secureAcceptanceCredentials($environment);

            $settings[$environment] = [
                'merchant_id' => $rest['merchant_id'] ?? '',
                'api_key_id' => $rest['api_key_id'] ?? '',
                'shared_secret_masked' => AppSettings::masked($rest['shared_secret_key'] ?? ''),
                'host' => $rest['host'] ?? '',
                'profile_id' => $secure['profile_id'] ?? '',
                'access_key' => $secure['access_key'] ?? '',
                'secret_masked' => AppSettings::masked($secure['secret_key'] ?? ''),
                'secure_acceptance_endpoint' => $secure['endpoint'] ?? '',
            ];
        }

        return $settings;
    }

    public function emails()
    {
        return view('cms.emails', [
            'mail' => AppSettings::mailSettings(),
            'canManageSmtp' => Auth::user()?->isAdmin() === true,
        ]);
    }

    public function emailsUpdate(Request $request)
    {
        $canManageSmtp = Auth::user()?->isAdmin() === true;

        $rules = [
            'mail_from_address' => ['required', 'email', 'max:190'],
            'mail_from_name' => ['required', 'string', 'max:190'],
            'foundation_notification_email' => $this->foundationNotificationEmailRules(),
        ];

        if ($canManageSmtp) {
            $rules = [
                'mail_mailer' => ['required', 'in:smtp,log'],
                'mail_host' => ['required', 'string', 'max:190'],
                'mail_port' => ['required', 'integer', 'min:1', 'max:65535'],
                'mail_username' => ['nullable', 'string', 'max:190'],
                'mail_password' => ['nullable', 'string'],
                'mail_encryption' => ['nullable', 'in:tls,ssl,null,none'],
            ] + $rules;
        }

        $data = $request->validate($rules);

        if ($canManageSmtp) {
            AppSettings::set('mail.mailer', $data['mail_mailer']);
            AppSettings::set('mail.host', $data['mail_host']);
            AppSettings::set('mail.port', $data['mail_port']);
            AppSettings::set('mail.username', $data['mail_username'] ?? '');

            if (filled($data['mail_password'] ?? null)) {
                AppSettings::set('mail.password', $data['mail_password']);
            }

            AppSettings::set('mail.encryption', in_array($data['mail_encryption'] ?? null, ['null', 'none'], true) ? '' : ($data['mail_encryption'] ?? 'tls'));
        }

        AppSettings::set('mail.from_address', $data['mail_from_address']);
        AppSettings::set('mail.from_name', $data['mail_from_name']);
        AppSettings::set('notifications.foundation_email', $this->normalizedFoundationNotificationEmails($data['foundation_notification_email']));

        return redirect()->route('cms.emails')->with('cms_notice', 'Configuración de emails guardada correctamente.');
    }

    private function foundationNotificationEmailRules(): array
    {
        return [
            'required',
            'string',
            'max:1000',
            function (string $attribute, mixed $value, \Closure $fail): void {
                $emails = preg_split('/\s*,\s*/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);

                if ($emails === []) {
                    $fail('Ingresa al menos un correo de Fundación.');

                    return;
                }

                foreach ($emails as $email) {
                    if (filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
                        $fail('Cada correo de Fundación debe ser válido y estar separado por coma.');

                        return;
                    }
                }
            },
        ];
    }

    private function normalizedFoundationNotificationEmails(string $emails): string
    {
        return collect(preg_split('/\s*,\s*/', $emails, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn (string $email): string => trim($email))
            ->unique()
            ->implode(', ');
    }

    public function emailFoundationPreview(Request $request, DonationNotificationService $notifications)
    {
        $this->requireAdmin();

        [$donation, $transaction, $isRecurringCharge] = $this->emailPreviewContext($request);

        return view('emails.foundation-donation', $notifications->foundationViewData($donation, $transaction, $isRecurringCharge));
    }

    public function emailDonorPreview(Request $request, DonationNotificationService $notifications)
    {
        $this->requireAdmin();

        [$donation, $transaction, $isRecurringCharge] = $this->emailPreviewContext($request);

        return view('emails.donor-donation', $notifications->donorViewData($donation, $transaction, $isRecurringCharge));
    }

    private function emailPreviewContext(Request $request): array
    {
        $isRecurringCharge = $request->query('tipo') === 'recurrente';

        $transaction = PaymentTransaction::query()
            ->with('donation')
            ->where('amount', '>', 0)
            ->when(
                $isRecurringCharge,
                fn ($query) => $query->where('provider', 'cybersource_recurring')->where('status', 'approved'),
                fn ($query) => $query->whereIn('provider', ['cybersource', 'cybersource_secure_acceptance', 'bank_transfer']),
            )
            ->latest('id')
            ->first();

        $donation = $transaction?->donation ?: Donation::query()->latest()->first();

        if (! $donation) {
            $donation = new Donation([
                'status' => 'paid',
                'donation_type' => $isRecurringCharge ? 'monthly' : 'single',
                'donation_duration' => $isRecurringCharge ? 'until_cancelled' : null,
                'amount' => 100,
                'first_name' => 'Luis Fernando',
                'first_last_name' => 'Vásquez',
                'second_last_name' => 'Galvez',
                'nit' => 'CF',
                'email' => 'donante@ejemplo.com',
                'phone' => '+502 0000 0000',
                'address' => 'Ciudad de Guatemala',
                'city' => 'Guatemala',
                'billing_country' => 'GT',
                'postal_code' => '01001',
                'cybersource_card_brand' => 'Visa',
                'cybersource_card_last_four' => '3705',
                'cybersource_card_exp_month' => '10',
                'cybersource_card_exp_year' => '2031',
            ]);
        }

        return [$donation, $transaction, $isRecurringCharge];
    }

    private function ensureCustomDonation(Donation $donation): void
    {
        abort_if(blank($donation->custom_token), 404);
    }

    private function customDonationValidatedData(Request $request): array
    {
        return $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'donation_type' => ['required', Rule::in(['single', 'monthly'])],
            'recurrence_months' => ['required_if:donation_type,monthly', 'nullable', 'integer', 'min:1', 'max:60'],
            'first_name' => ['required', 'string', 'max:120'],
            'first_last_name' => ['required', 'string', 'max:120'],
            'second_last_name' => ['nullable', 'string', 'max:120'],
            'nit' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'billing_department' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
        ]);
    }

    private function customDonationPayload(array $data): array
    {
        $isMonthly = $data['donation_type'] === 'monthly';
        $months = $isMonthly ? (int) $data['recurrence_months'] : null;

        return [
            'donation_type' => $data['donation_type'],
            'donation_duration' => $isMonthly ? 'custom_' . $months . '_months' : null,
            'amount' => $data['amount'],
            'first_name' => $data['first_name'],
            'first_last_name' => $data['first_last_name'],
            'second_last_name' => $data['second_last_name'] ?? null,
            'nit' => $data['nit'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'city' => $data['city'],
            'billing_country' => 'GT',
            'billing_department' => $data['billing_department'] ?? 'Guatemala',
            'postal_code' => $data['postal_code'],
        ];
    }

    private function requireAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }

    private function donationStatusOptions(): array
    {
        return [
            'draft' => 'Borrador',
            'pending_payment' => 'Pendiente de pago',
            'paid' => 'Pagado',
            'pending_bank_transfer' => 'Transferencia pendiente',
            'payment_failed' => 'Pago rechazado',
            'cancelled' => 'Cancelado',
        ];
    }

    private function recurringSchedule(Donation $donation): array
    {
        if ($donation->donation_type !== 'monthly') {
            return [];
        }

        if (in_array($donation->recurring_status, ['cancelled', 'completed', 'tokenization_failed'], true)) {
            return [];
        }

        if (blank($donation->cybersource_customer_id) || blank($donation->cybersource_payment_instrument_id)) {
            return [];
        }

        $displayTimezone = config('app.display_timezone', 'America/Guatemala');
        $firstPayment = $donation->transactions
            ->filter(fn (PaymentTransaction $transaction): bool => in_array($transaction->provider, ['cybersource', 'cybersource_secure_acceptance'], true)
                && $transaction->status === 'approved'
                && (float) $transaction->amount > 0)
            ->sortBy(fn (PaymentTransaction $transaction) => $transaction->processed_at ?: $transaction->created_at)
            ->first();

        $firstChargeDate = ($firstPayment?->processed_at ?: $donation->submitted_at ?: $donation->created_at)
            ?->copy()
            ->timezone($displayTimezone);

        if (! $firstChargeDate) {
            return [];
        }

        $lastCharge = RecurrenceOption::lastChargeFor($donation->donation_duration, $firstChargeDate);

        return [
            'first_charge' => $firstChargeDate,
            'next_charge' => $donation->next_recurring_charge_at
                ? $donation->next_recurring_charge_at->copy()->timezone($displayTimezone)
                : RecurrenceOption::nextChargeFor($donation->donation_duration, $firstChargeDate),
            'last_charge' => $lastCharge,
            'is_until_cancelled' => $lastCharge === null,
        ];
    }

    private function uniqueRecurrenceKey(string $name): string
    {
        $base = Str::slug($name, '_') ?: 'recurrencia';
        $key = $base;
        $suffix = 2;

        while (RecurrenceOption::query()->where('key', $key)->exists()) {
            $key = $base . '_' . $suffix;
            $suffix++;
        }

        return $key;
    }
}
