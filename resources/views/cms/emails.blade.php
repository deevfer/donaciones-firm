@extends('cms.layout')

@section('title', 'Emails')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Emails</p>
            <h1>Configuración de correos</h1>
            <p class="page-copy">
                @if($canManageSmtp)
                    Administra el SMTP, remitente y correos internos que reciben las notificaciones de Fundación.
                @else
                    Administra el remitente y los correos internos que reciben las notificaciones de Fundación.
                @endif
            </p>
        </div>
    </div>

    <form class="section-stack" method="post" action="{{ route('cms.emails.update') }}">
        @csrf
        @method('put')

        @if($canManageSmtp)
            <section class="card card-pad">
                <h2 class="panel-title">Vistas previas</h2>
                <div class="form-actions" style="justify-content: flex-start;">
                    <a class="ghost-button" href="{{ route('cms.emails.preview.foundation') }}" target="_blank" rel="noopener">Fundación</a>
                    <a class="ghost-button" href="{{ route('cms.emails.preview.donor') }}" target="_blank" rel="noopener">Donante</a>
                    <a class="ghost-button" href="{{ route('cms.emails.preview.foundation', ['tipo' => 'recurrente']) }}" target="_blank" rel="noopener">Fundación recurrente</a>
                    <a class="ghost-button" href="{{ route('cms.emails.preview.donor', ['tipo' => 'recurrente']) }}" target="_blank" rel="noopener">Donante recurrente</a>
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="panel-title">SMTP</h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="mail_mailer">Mailer</label>
                        <select id="mail_mailer" name="mail_mailer" required>
                            <option value="smtp" @selected(old('mail_mailer', $mail['mailer']) === 'smtp')>SMTP</option>
                            <option value="log" @selected(old('mail_mailer', $mail['mailer']) === 'log')>Log</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="mail_host">Host</label>
                        <input id="mail_host" name="mail_host" value="{{ old('mail_host', $mail['host']) }}" placeholder="smtp.tudominio.com" required>
                    </div>

                    <div class="field">
                        <label for="mail_port">Puerto</label>
                        <input id="mail_port" name="mail_port" type="number" min="1" max="65535" value="{{ old('mail_port', $mail['port']) }}" placeholder="587" required>
                    </div>

                    <div class="field">
                        <label for="mail_encryption">Encriptación</label>
                        <select id="mail_encryption" name="mail_encryption">
                            <option value="tls" @selected(old('mail_encryption', $mail['encryption']) === 'tls')>TLS</option>
                            <option value="ssl" @selected(old('mail_encryption', $mail['encryption']) === 'ssl')>SSL</option>
                            <option value="none" @selected(blank(old('mail_encryption', $mail['encryption'])))>Ninguna</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="mail_username">Usuario</label>
                        <input id="mail_username" name="mail_username" value="{{ old('mail_username', $mail['username']) }}" placeholder="usuario@tudominio.com">
                    </div>

                    <div class="field">
                        <label for="mail_password">Password</label>
                        <input id="mail_password" name="mail_password" type="password" placeholder="{{ filled($mail['password']) ? 'Contraseña configurada' : 'tu_password' }}">
                    </div>
                </div>
            </section>
        @endif

        <section class="card card-pad">
            <h2 class="panel-title">Remitente y notificaciones</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="mail_from_address">Correo remitente</label>
                    <input id="mail_from_address" name="mail_from_address" type="email" value="{{ old('mail_from_address', $mail['from_address']) }}" placeholder="donaciones@tudominio.com" required>
                </div>

                <div class="field">
                    <label for="mail_from_name">Nombre remitente</label>
                    <input id="mail_from_name" name="mail_from_name" value="{{ old('mail_from_name', $mail['from_name']) }}" placeholder="Casa Ronald McDonald Guatemala" required>
                </div>

                <div class="field full">
                    <label for="foundation_notification_email">Correo de Fundación</label>
                    <input id="foundation_notification_email" name="foundation_notification_email" type="text" value="{{ old('foundation_notification_email', $mail['foundation_email']) }}" placeholder="correo1@dominio.com, correo2@dominio.com" required>
                    <small class="muted">Puedes agregar varios correos separados por coma.</small>
                </div>
            </div>
        </section>

        <div class="form-actions">
            <button class="button" type="submit">Guardar configuración de emails</button>
        </div>
    </form>
@endsection
