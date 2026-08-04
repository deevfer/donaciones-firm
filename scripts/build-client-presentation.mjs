import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const outDir = path.join(root, 'storage/presentation');
const screenshotDir = path.join(outDir, 'screenshots');

fs.mkdirSync(outDir, { recursive: true });
fs.mkdirSync(screenshotDir, { recursive: true });

const esc = (value) => String(value).replace(/[&<>"']/g, (char) => ({
  '&': '&amp;',
  '<': '&lt;',
  '>': '&gt;',
  '"': '&quot;',
  "'": '&#039;',
}[char]));

const asset = (relativePath) => path.join(root, 'public', relativePath);
const fileUrl = (filePath) => `file://${filePath}`;
const logo = fileUrl(asset('assets/donaciones/logo-guatemala.svg'));
const family = fileUrl(asset('assets/donaciones/familia.webp'));
const homeShot = fileUrl(path.join(screenshotDir, 'home-public.png'));
const mealIcon = fileUrl(asset('assets/donation-impact-icons/home-cooked-meals.png'));
const hygieneIcon = fileUrl(asset('assets/donation-impact-icons/dental-care.png'));
const playIcon = fileUrl(asset('assets/donation-impact-icons/playrooms.png'));
const bedIcon = fileUrl(asset('assets/donation-impact-icons/private-bedrooms.png'));

const bullets = (items) => `<ul class="bullets">${items.map((item) => `<li>${item}</li>`).join('')}</ul>`;
const header = (kicker = 'Entrega final') => `
  <div class="slide-header">
    <img src="${logo}" alt="Casa Ronald McDonald Guatemala">
    <span>${kicker}</span>
  </div>
`;

const amountButtons = `
  <div class="amount-grid">
    <button class="amount is-active">Q25</button>
    <button class="amount">Q50</button>
    <button class="amount">Q75</button>
    <button class="amount">Q100</button>
    <button class="amount">Otro</button>
  </div>
  <div class="impact-strip">
    <img src="${mealIcon}" alt="">
    <span>Proporciona un tiempo de comida nutritiva para una familia.</span>
  </div>
`;

const stepper = (active) => `
  <div class="stepper">
    ${[1, 2, 3].map((step) => `
      <div class="step ${active === step ? 'active' : ''}">
        <span>${step}</span>
        <strong>${step === 1 ? 'Monto' : step === 2 ? 'Datos' : 'Resumen'}</strong>
      </div>
    `).join('')}
  </div>
`;

const input = (label, value, wide = false) => `
  <div class="input ${wide ? 'wide' : ''}">
    <label>${label}</label>
    <span>${value}</span>
  </div>
`;

const dashboardMock = `
  <div class="cms-shot">
    <aside>
      <img src="${logo}" alt="">
      <nav>
        <b>Dashboard</b><b>Donaciones</b><b>Personalizadas</b><b>Montos</b><b>Recurrencias</b><b>Configuración</b>
      </nav>
      <div class="user-box"><strong>Usuario</strong><span>operador@fundacion.org.gt</span><small>Operador</small></div>
    </aside>
    <main>
      <div class="cms-top"><span>Buscar donantes, correo, NIT...</span><strong>Operador</strong></div>
      <h3>Dashboard</h3>
      <div class="stats"><article><span>Donado hoy</span><strong>Q1,250.00</strong></article><article><span>Donado esta semana</span><strong>Q8,740.00</strong></article><article><span>Donado este mes</span><strong>Q28,320.00</strong></article></div>
      <section class="chart">
        <div class="chart-title"><strong>Donaciones</strong><span>Última semana</span></div>
        <div class="bars">${[28, 42, 18, 62, 34, 78, 54].map((h, i) => `<i style="height:${h}%"><em>${['24/07','25/07','26/07','27/07','28/07','29/07','30/07'][i]}</em></i>`).join('')}</div>
      </section>
      <div class="cms-panels"><section><h4>Resumen</h4><p>42 donaciones registradas</p><p>11 donaciones recurrentes</p><p>3 transferencias pendientes</p></section><section><h4>Top donantes</h4><p><b>Empresa aliada</b><br>Q5,000.00</p><p><b>Donante recurrente</b><br>Q1,200.00</p></section></div>
    </main>
  </div>
`;

const donationsTableMock = `
  <div class="module-shot">
    <div class="module-head"><h3>Donaciones</h3><button>Donaciones personalizadas</button></div>
    <div class="filter-row"><span>Buscar donantes, correo, NIT...</span><span>Estado: Todos</span></div>
    <table>
      <thead><tr><th>Donante</th><th>Tipo</th><th>Monto</th><th>Estado</th><th>Fecha</th><th></th></tr></thead>
      <tbody>
        ${[
          ['Fundación Aliada', 'Única', 'Q5,000.00', 'Pagado', '30/07/2026'],
          ['María López', 'Mensual', 'Q100.00', 'Pagado', '30/07/2026'],
          ['Carlos Méndez', 'Única', 'Q300.00', 'Transferencia pendiente', '29/07/2026'],
          ['Ana García', 'Mensual', 'Q75.00', 'Pagado', '28/07/2026'],
        ].map((row) => `<tr>${row.map((cell, index) => `<td>${index === 3 ? `<span class="pill">${cell}</span>` : cell}</td>`).join('')}<td><button class="ghost">Ver</button></td></tr>`).join('')}
      </tbody>
    </table>
  </div>
`;

const customDonationMock = `
  <div class="module-shot">
    <div class="module-head"><h3>Donaciones personalizadas</h3><button>Nueva donación</button></div>
    <div class="form-grid">
      ${input('Monto en quetzales', 'Q25,000.00')}
      ${input('Tipo de donación', 'Pago recurrente')}
      ${input('Duración', '12 meses')}
      ${input('Correo', 'contacto@empresa.com')}
      ${input('Nombre', 'Empresa Aliada')}
      ${input('NIT / CF', 'CF')}
      ${input('Dirección', 'Guatemala, Guatemala', true)}
    </div>
    <div class="link-card"><strong>Link único de pago</strong><span>casaronaldmcdonald.com.gt/donacion-personalizada/••••••</span></div>
  </div>
`;

const settingsMock = `
  <div class="module-shot">
    <div class="module-head"><h3>Configuración operativa</h3></div>
    <div class="settings-grid">
      <section><h4>Montos</h4><p>Q25, Q50, Q75, Q100 y otro monto.</p><p>Incluye texto de impacto e ícono por monto.</p></section>
      <section><h4>Recurrencias</h4><p>Hasta cancelar, 3, 6, 12 meses o planes personalizados.</p><p>El operador puede crear y editar opciones.</p></section>
      <section><h4>Cuenta bancaria</h4><p>Datos visibles para donaciones por transferencia.</p><p>La transferencia solo aplica en pago único.</p></section>
    </div>
  </div>
`;

const emailCard = (type) => `
  <div class="email-shot">
    <div class="receipt">
      <img src="${logo}" alt="">
      <h3>${type === 'donor' ? 'Gracias por tu donación' : 'Nueva donación registrada'}</h3>
      <table>
        <tr><th>Monto</th><td>Q100.00</td></tr>
        <tr><th>Tipo</th><td>Donación mensual</td></tr>
        <tr><th>Estado</th><td><span class="status-ok">Pagado</span></td></tr>
        <tr><th>Referencia</th><td>DON-20260730</td></tr>
        <tr><th>Fecha</th><td>30/07/2026 10:25 GT</td></tr>
        ${type === 'donor' ? '<tr><th>Tarjeta</th><td>Visa con terminación 1234</td></tr>' : '<tr><th>Donante</th><td>María López · maria@email.com</td></tr>'}
      </table>
      ${type === 'donor' ? '<button>Cancelar cobros automáticos</button>' : '<p class="email-note">El correo interno recibe los detalles necesarios sin datos sensibles de tarjeta.</p>'}
    </div>
  </div>
`;

const systemUrls = `
  <div class="url-cards">
    <article>
      <span>Formulario público de donaciones</span>
      <strong>https://casaronaldmcdonald.com.gt/</strong>
    </article>
    <article>
      <span>Acceso al sistema de gestión</span>
      <strong>https://casaronaldmcdonald.com.gt/cms</strong>
    </article>
  </div>
`;

const slides = [
  `
    <section class="slide cover">
      <div class="cover-copy">
        <img src="${logo}" class="cover-logo" alt="">
        <p class="eyebrow">Entrega final del proyecto</p>
        <h1>Sistema de donaciones digitales</h1>
        <p>Formulario público, checkout, panel de gestión y comunicaciones automáticas para Casa Ronald McDonald Guatemala.</p>
      </div>
      <div class="cover-photo"><img src="${family}" alt=""></div>
    </section>
  `,
  `
    <section class="slide">
      ${header('URLs de acceso')}
      <div class="url-slide">
        <div>
          <p class="eyebrow">Sistema en producción</p>
          <h2>Rutas principales para operación y donación.</h2>
          <p>Estas son las direcciones públicas del sistema. No se incluyen usuarios ni contraseñas en esta presentación.</p>
        </div>
        ${systemUrls}
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Experiencia pública')}
      <div class="two-col">
        <div>
          <p class="eyebrow">Formulario de donación</p>
          <h2>Una experiencia simple, clara y responsive.</h2>
          ${bullets([
            'El donante selecciona monto, tipo de donación y recurrencia desde el primer paso.',
            'El diseño mantiene la identidad visual de Casa Ronald McDonald Guatemala.',
            'La experiencia está optimizada para escritorio y dispositivos móviles.',
          ])}
        </div>
        <div class="screenshot-frame"><img src="${homeShot}" alt="Formulario público"></div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Flujo de donación')}
      <div class="two-col">
        <div class="public-mock">
          <h3>Tu donación ayuda a mantener a las familias unidas.</h3>
          <p>Cada aporte permite que un niño enfermo tenga a su familia cerca mientras recibe tratamiento.</p>
          ${stepper(1)}
          <h4>¿Cuánto quieres donar?</h4>
          <div class="toggle"><b>Donación única</b><span>Mensual</span></div>
          ${amountButtons}
          <button class="primary">Siguiente</button>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Paso 1</p>
          <h2>Monto y tipo de donación</h2>
          ${bullets([
            'Montos predefinidos editables desde el CMS.',
            'Opción de “Otro” para que el donante ingrese un monto libre.',
            'Texto de impacto asociado a cada valor para reforzar el propósito de la donación.',
            'Donación única o mensual desde el mismo formulario.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Flujo de donación')}
      <div class="two-col">
        <div class="public-mock">
          ${stepper(2)}
          <h3>Datos personales</h3>
          <div class="form-grid">
            ${input('Nombre', 'María')}
            ${input('Primer apellido', 'López')}
            ${input('Segundo apellido', 'García')}
            ${input('NIT / CF', 'CF')}
            ${input('Email', 'maria@email.com')}
            ${input('Teléfono', '+502 0000 0000')}
            ${input('Dirección', 'Guatemala, Guatemala', true)}
            ${input('Ciudad', 'Guatemala')}
            ${input('Código postal', '01001')}
          </div>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Paso 2</p>
          <h2>Datos del donante</h2>
          ${bullets([
            'Los campos clave se guardan para facturación, resumen y notificaciones.',
            'El correo del donante se utiliza para enviar el comprobante de la donación.',
            'La información ingresada acompaña al donante durante el checkout y el resumen final.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Flujo de donación')}
      <div class="two-col">
        <div class="public-mock">
          ${stepper(3)}
          <h3>Revisa tu donación</h3>
          <div class="summary-card">
            <p><b>Monto:</b> Q100.00</p>
            <p><b>Tipo:</b> Donación mensual</p>
            <p><b>Duración:</b> Hasta cancelar</p>
            <hr>
            <p><b>Nombre:</b> María López García</p>
            <p><b>Correo:</b> maria@email.com</p>
            <p><b>Teléfono:</b> +502 0000 0000</p>
          </div>
          <button class="primary">Donar ahora ♥</button>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Paso 3</p>
          <h2>Resumen antes del pago</h2>
          ${bullets([
            'El donante confirma monto, tipo, recurrencia y datos personales.',
            'El botón final mantiene el lenguaje de acción de la campaña.',
            'Las donaciones mensuales muestran su duración o modalidad “Hasta cancelar”.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Checkout')}
      <div class="two-col">
        <div class="checkout-mock">
          <h3>Checkout</h3>
          <div class="checkout-layout">
            <div>
              <h4>Dirección de facturación</h4>
              <div class="form-grid">${input('País o región', 'Guatemala', true)}${input('Nombre', 'María')}${input('Primer apellido', 'López')}${input('Dirección', 'Guatemala, Guatemala', true)}${input('Ciudad', 'Guatemala')}${input('Teléfono', '+502 0000 0000')}</div>
              <h4>Información de pago</h4>
              <div class="payment-choice"><b>Pago con tarjeta</b><span>Transferencia bancaria</span></div>
            </div>
            <aside><h4>Resumen de orden</h4><p>Donación Casa Ronald McDonald</p><strong>Q100.00</strong><hr><p>Total</p><strong>Q100.00</strong></aside>
          </div>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Pago seguro</p>
          <h2>Checkout con resumen permanente</h2>
          ${bullets([
            'El resumen de orden se mantiene visible para claridad del donante.',
            'La facturación puede editarse antes de finalizar.',
            'El pago con tarjeta se procesa mediante formulario seguro externo, sin almacenar datos sensibles.',
            'El flujo mantiene al donante dentro de una experiencia consistente y clara.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Métodos de pago')}
      <div class="two-col">
        <div class="checkout-mock">
          <h3>Transferencia bancaria</h3>
          <div class="bank-card">
            <h4>Datos para realizar la transferencia</h4>
            <p><b>Banco:</b> Banco de Guatemala</p>
            <p><b>Cuenta:</b> Monetaria 000-000000-0</p>
            <p><b>Nombre:</b> Fundación Infantil Ronald McDonald Guatemala</p>
            <p><b>Referencia:</b> Nombre completo o NIT del donante</p>
          </div>
          <button class="primary">♥ Finalizar donación</button>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Pago único</p>
          <h2>Opción de transferencia bancaria</h2>
          ${bullets([
            'Disponible únicamente para donaciones de pago único.',
            'Los datos bancarios se administran desde el CMS.',
            'La donación queda pendiente hasta que el equipo confirme el pago.',
            'Al marcarla como pagada, se refleja en dashboard y reportes.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Confirmación')}
      <div class="two-col">
        <div class="thankyou-mock">
          <img src="${logo}" alt="">
          <h3>Gracias por tu donación</h3>
          <p>Tu aporte ayuda a mantener a las familias cerca del hospital.</p>
          <div class="summary-card">
            <p><b>Monto:</b> Q100.00</p>
            <p><b>Tipo:</b> Mensual</p>
            <p><b>Estado:</b> Pagado</p>
            <p><b>Referencia:</b> DON-20260730</p>
          </div>
          <a>Cancelar cobros automáticos</a>
        </div>
        <div class="copy-block">
          <p class="eyebrow">Thank you page</p>
          <h2>Cierre claro para el donante</h2>
          ${bullets([
            'Muestra el resumen de la donación realizada.',
            'Incluye estado, referencia y detalles principales.',
            'Para donaciones “Hasta cancelar”, muestra enlace de cancelación de cobros automáticos.',
            'Cierra el proceso con una confirmación clara para el donante.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('CMS · Rol operador')}
      <div class="two-col wide-left">
        ${dashboardMock}
        <div class="copy-block">
          <p class="eyebrow">Panel principal</p>
          <h2>Dashboard operativo</h2>
          ${bullets([
            'Vista rápida de ingresos diarios, semanales y mensuales.',
            'Gráfica filtrable por periodo para analizar comportamiento de donaciones.',
            'Resumen de recurrencias, transferencias pendientes y actividad reciente.',
            'Top donantes y últimas donaciones para seguimiento operativo.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('CMS · Rol operador')}
      <div class="two-col wide-left">
        ${donationsTableMock}
        <div class="copy-block">
          <p class="eyebrow">Historial</p>
          <h2>Gestión de donaciones</h2>
          ${bullets([
            'Consulta de donantes por nombre, correo, NIT o teléfono.',
            'Tabla paginada para mantener la vista ordenada.',
            'Detalle de cada donación con datos del donante, facturación y transacciones registradas.',
            'Cambio manual de estado, útil para confirmar transferencias bancarias.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('CMS · Rol operador')}
      <div class="two-col wide-left">
        ${customDonationMock}
        <div class="copy-block">
          <p class="eyebrow">Donaciones personalizadas</p>
          <h2>Links únicos para aportes especiales</h2>
          ${bullets([
            'Permite crear donaciones con monto libre para empresas o donantes especiales.',
            'Puede definirse como pago único o recurrente.',
            'La recurrencia personalizada permite rangos de 1 a 60 meses.',
            'La información del formulario es editable sin cambiar el link enviado al donante.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('CMS · Rol operador')}
      <div class="two-col wide-left">
        ${settingsMock}
        <div class="copy-block">
          <p class="eyebrow">Configuración operativa</p>
          <h2>Montos, recurrencias y banco</h2>
          ${bullets([
            'Los montos públicos se ajustan desde el CMS sin intervención técnica.',
            'Cada monto permite administrar su texto de impacto e ícono.',
            'Las recurrencias controlan la duración visible en el formulario.',
            'La cuenta bancaria puede actualizarse cuando la Fundación lo necesite.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Comunicaciones')}
      <div class="two-col">
        ${emailCard('donor')}
        <div class="copy-block">
          <p class="eyebrow">Correo al donante</p>
          <h2>Confirmación automática</h2>
          ${bullets([
            'El donante recibe el resumen de su aporte.',
            'Incluye monto, tipo, estado, referencia y fecha.',
            'Si aplica, muestra los últimos dígitos de la tarjeta sin exponer datos sensibles.',
            'En donaciones “Hasta cancelar”, incluye botón para cancelar cobros automáticos.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide">
      ${header('Comunicaciones')}
      <div class="two-col">
        ${emailCard('foundation')}
        <div class="copy-block">
          <p class="eyebrow">Correo a Fundación</p>
          <h2>Notificación interna</h2>
          ${bullets([
            'El equipo recibe una notificación cuando ingresa una nueva donación.',
            'Incluye datos útiles de seguimiento: monto, estado, referencia, donante y contacto.',
            'No incluye número de tarjeta, CVV ni datos sensibles de pago.',
            'También se envía en cobros recurrentes exitosos.',
          ])}
        </div>
      </div>
    </section>
  `,
  `
    <section class="slide closing">
      ${header('Cierre')}
      <div class="closing-grid">
        <div>
          <p class="eyebrow">Proyecto listo para entrega</p>
          <h2>Una plataforma integral para recibir, gestionar y dar seguimiento a donaciones.</h2>
        </div>
        <div class="delivery-list">
          <article><strong>Formulario público</strong><span>Donación única, mensual, montos editables y experiencia responsive.</span></article>
          <article><strong>Checkout</strong><span>Pago con tarjeta, transferencia bancaria y resumen de orden.</span></article>
          <article><strong>CMS operador</strong><span>Dashboard, historial, personalizadas, montos, recurrencias y configuración operativa.</span></article>
          <article><strong>Correos</strong><span>Notificaciones automáticas para Fundación y donante.</span></article>
        </div>
      </div>
      <div class="footer-brand"><img src="${logo}" alt=""><span>Casa Ronald McDonald Guatemala</span></div>
    </section>
  `,
];

const html = `<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrega final · Sistema de donaciones</title>
  <style>
    @font-face { font-family: AudreyText; src: url("${fileUrl(asset('assets/donaciones/fonts/AudreyText-Regular.ttf'))}"); font-weight: 400; }
    @font-face { font-family: AudreyText; src: url("${fileUrl(asset('assets/donaciones/fonts/AudreyText-Bold.ttf'))}"); font-weight: 700; }
    @font-face { font-family: AudreyDisplay; src: url("${fileUrl(asset('assets/donaciones/fonts/AudreyDisplay-Bold.ttf'))}"); font-weight: 700; }
    @page { size: 16in 9in; margin: 0; }
    * { box-sizing: border-box; }
    body { margin: 0; background: #fbf8e8; color: #070707; font-family: AudreyText, Arial, sans-serif; }
    .slide { width: 16in; height: 9in; padding: .58in .72in; page-break-after: always; position: relative; overflow: hidden; background: #fbf8e8; }
    .slide::after { content: ""; position: absolute; inset: auto 0 0 0; height: .08in; background: #ed1b2f; }
    .slide-header { display: flex; align-items: center; justify-content: space-between; height: .62in; margin-bottom: .36in; }
    .slide-header img { width: 1.5in; height: auto; }
    .slide-header span { color: #ed1b2f; font-weight: 700; text-transform: uppercase; font-size: .15in; }
    h1, h2, h3, h4, p { margin: 0; }
    h1, h2, h3 { font-family: AudreyDisplay, AudreyText, Arial, sans-serif; letter-spacing: 0; }
    h1 { font-size: .78in; line-height: .9; }
    h2 { font-size: .48in; line-height: 1.02; }
    h3 { font-size: .3in; line-height: 1.08; }
    h4 { font-size: .18in; margin-top: .2in; margin-bottom: .12in; }
    p { font-size: .2in; line-height: 1.25; }
    .eyebrow { color: #ed1b2f; font-weight: 700; text-transform: uppercase; font-size: .14in; margin-bottom: .14in; }
    .cover { display: grid; grid-template-columns: 1fr 1.05fr; gap: .7in; align-items: center; }
    .cover::before { content: ""; position: absolute; right: -1.2in; top: -1.1in; width: 5.8in; height: 5.8in; border-radius: 50%; background: #c9c2ff; opacity: .8; }
    .cover-copy { position: relative; z-index: 1; }
    .cover-copy > p:not(.eyebrow) { max-width: 5.2in; margin-top: .48in; font-size: .26in; }
    .cover-logo { width: 1.75in; margin-bottom: .72in; }
    .cover-photo { position: relative; z-index: 1; border-radius: .16in; overflow: hidden; box-shadow: 0 .18in .42in rgba(20,20,20,.12); }
    .cover-photo img { width: 100%; display: block; }
    .url-cards { display: grid; gap: .12in; margin-top: .34in; max-width: 5.6in; }
    .url-cards article { border: .012in solid #ddd6bd; background: #fffdf2; border-radius: .1in; padding: .16in .2in; display: grid; gap: .04in; }
    .url-cards span { color: #666; font-size: .13in; font-weight: 700; text-transform: uppercase; }
    .url-cards strong { color: #ed1b2f; font-size: .22in; overflow-wrap: anywhere; }
    .url-slide { display: grid; grid-template-columns: 5.4in 1fr; gap: .7in; align-items: center; height: 6.8in; }
    .url-slide p:not(.eyebrow) { margin-top: .24in; max-width: 5.1in; font-size: .24in; }
    .url-slide .url-cards { max-width: none; margin-top: 0; }
    .url-slide .url-cards article { padding: .32in; min-height: 1.55in; justify-content: center; }
    .url-slide .url-cards strong { font-size: .3in; }
    .two-col { display: grid; grid-template-columns: 6.5in 1fr; gap: .56in; align-items: center; height: calc(100% - 1in); }
    .two-col.wide-left { grid-template-columns: 9.5in 1fr; }
    .copy-block { align-self: center; }
    .bullets { padding: 0; margin: .3in 0 0; list-style: none; display: grid; gap: .14in; }
    .bullets li { font-size: .2in; line-height: 1.25; padding-left: .28in; position: relative; }
    .bullets li::before { content: ""; width: .1in; height: .1in; border-radius: 50%; background: #ed1b2f; position: absolute; left: 0; top: .08in; }
    .screenshot-frame { background: white; border: .012in solid #ddd6bd; border-radius: .13in; overflow: hidden; box-shadow: 0 .16in .36in rgba(30,30,30,.1); height: 6.2in; }
    .screenshot-frame img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; }
    .public-mock, .checkout-mock, .thankyou-mock, .module-shot, .email-shot { background: #fffdf2; border: .015in solid #ddd6bd; border-radius: .12in; padding: .28in; box-shadow: 0 .12in .26in rgba(30,30,30,.07); }
    .public-mock p { margin: .08in 0 .22in; }
    .stepper { display: flex; justify-content: center; gap: .58in; margin: .2in 0 .24in; }
    .step { text-align: center; color: #777; font-size: .13in; }
    .step span { display: grid; place-items: center; width: .34in; height: .34in; margin: 0 auto .06in; border-radius: 50%; background: #d0d0d0; color: #777; font-weight: 700; }
    .step.active { color: #ed1b2f; }
    .step.active span { background: #ed1b2f; color: white; }
    .toggle, .payment-choice { display: grid; grid-template-columns: 1fr 1fr; border: .06in solid #eee; border-radius: .08in; overflow: hidden; margin-bottom: .18in; }
    .toggle b, .payment-choice b { background: #ed1b2f; color: white; padding: .18in; text-align: center; border-radius: .06in; }
    .toggle span, .payment-choice span { padding: .18in; text-align: center; color: #777; background: #f7f7f7; }
    .amount-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: .12in; }
    .amount { min-height: .58in; border: .028in solid #ed1b2f; color: #ed1b2f; background: transparent; border-radius: .06in; font-weight: 700; font-size: .18in; }
    .amount.is-active { background: #ed1b2f; color: white; }
    .impact-strip { margin: .16in 0 .2in; border: .012in solid #ddd6bd; border-radius: .06in; min-height: .62in; display: flex; align-items: center; justify-content: center; gap: .18in; font-size: .19in; }
    .impact-strip img { width: .44in; height: .44in; object-fit: contain; }
    .primary { width: 100%; background: #ed1b2f; color: white; border: 0; border-radius: .07in; min-height: .58in; font-weight: 700; font-size: .19in; }
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: .14in; }
    .input { border: .012in solid #cfcab8; border-radius: .05in; padding: .1in .12in; min-height: .56in; background: #fffef5; }
    .input.wide { grid-column: 1 / -1; }
    .input label { display: block; font-size: .11in; font-weight: 700; margin-bottom: .03in; }
    .input span { font-size: .17in; }
    .summary-card { background: white; border-radius: .1in; padding: .24in; margin: .2in 0; display: grid; gap: .12in; }
    .summary-card p { font-size: .19in; }
    .checkout-layout { display: grid; grid-template-columns: 1fr 2.5in; gap: .2in; }
    .checkout-layout aside { border: .012in solid #ddd6bd; border-radius: .08in; padding: .18in; background: #fbf8e8; position: sticky; top: 0; }
    .checkout-layout aside strong { display: block; font-size: .25in; margin: .08in 0; }
    .bank-card { border: .012in solid #ddd6bd; border-radius: .08in; padding: .25in; margin: .2in 0; background: white; }
    .bank-card p { font-size: .19in; margin-top: .1in; }
    .thankyou-mock { text-align: center; max-width: 5.6in; margin: 0 auto; }
    .thankyou-mock img { width: 1.3in; margin-bottom: .24in; }
    .thankyou-mock a { color: #ed1b2f; font-weight: 700; font-size: .18in; }
    .cms-shot { display: grid; grid-template-columns: 2.1in 1fr; height: 6.9in; background: white; border: .015in solid #ddd6bd; border-radius: .1in; overflow: hidden; box-shadow: 0 .12in .28in rgba(30,30,30,.08); }
    .cms-shot aside { background: #fffdf2; padding: .18in; border-right: .012in solid #e6dfc8; }
    .cms-shot aside img { width: .78in; }
    .cms-shot nav { display: grid; gap: .08in; margin: .24in 0; }
    .cms-shot nav b { padding: .09in .12in; border-radius: .06in; font-size: .12in; }
    .cms-shot nav b:first-child { background: #fde1e5; color: #ed1b2f; }
    .user-box { background: #fbf8e8; border-radius: .08in; padding: .12in; display: grid; gap: .03in; font-size: .11in; }
    .cms-shot main { padding: .2in; }
    .cms-top { display: flex; justify-content: space-between; align-items: center; font-size: .12in; color: #777; margin-bottom: .18in; }
    .cms-top span { border: .01in solid #ddd6bd; border-radius: .16in; padding: .08in .16in; min-width: 3in; }
    .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: .12in; margin: .15in 0; }
    .stats article { border: .012in solid #ddd6bd; border-radius: .08in; padding: .14in; }
    .stats span { color: #666; font-size: .11in; }
    .stats strong { display: block; font-size: .22in; margin-top: .05in; }
    .chart { border: .012in solid #ddd6bd; border-radius: .08in; padding: .16in; height: 2.35in; }
    .chart-title { display: flex; justify-content: space-between; font-size: .12in; }
    .chart-title span { border: .01in solid #ddd6bd; border-radius: .05in; padding: .06in .12in; }
    .bars { height: 1.6in; border-bottom: .012in solid #ddd6bd; display: flex; align-items: end; gap: .18in; padding: .25in .18in 0; }
    .bars i { flex: 1; border-radius: .05in .05in 0 0; background: #ed1b2f; position: relative; }
    .bars i:nth-child(odd) { background: #ddd8c5; }
    .bars em { position: absolute; left: 50%; transform: translateX(-50%); bottom: -.24in; font-style: normal; font-size: .09in; color: #555; }
    .cms-panels { display: grid; grid-template-columns: 1fr 1fr; gap: .12in; margin-top: .12in; }
    .cms-panels section { border: .012in solid #ddd6bd; border-radius: .08in; padding: .16in; min-height: 1.1in; }
    .cms-panels p { font-size: .14in; margin-top: .08in; }
    .module-shot { height: 6.8in; }
    .module-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: .18in; }
    .module-head button { background: #ed1b2f; color: white; border: 0; border-radius: .06in; padding: .12in .2in; font-weight: 700; }
    .filter-row, .link-card { border: .012in solid #ddd6bd; border-radius: .08in; padding: .14in; margin-bottom: .18in; display: flex; justify-content: space-between; color: #666; }
    table { width: 100%; border-collapse: collapse; font-size: .14in; }
    th { color: #666; text-align: left; font-size: .11in; text-transform: uppercase; }
    td, th { padding: .13in .08in; border-bottom: .012in solid #e4ddc6; }
    .pill, .status-ok { background: #dbf6e5; color: #0d7a39; border-radius: 999px; padding: .05in .1in; font-weight: 700; font-size: .1in; }
    .ghost { background: white; border: .012in solid #ddd6bd; border-radius: .06in; padding: .08in .14in; font-weight: 700; }
    .settings-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: .16in; height: 5.7in; align-content: center; }
    .settings-grid section { border: .012in solid #ddd6bd; border-radius: .1in; padding: .22in; background: white; min-height: 2.2in; }
    .settings-grid p { margin-top: .14in; font-size: .17in; }
    .email-shot { display: flex; justify-content: center; align-items: center; min-height: 6.3in; }
    .receipt { width: 3.7in; background: white; border-radius: .18in; padding: .28in; box-shadow: 0 .16in .36in rgba(0,0,0,.12); text-align: center; position: relative; }
    .receipt::after { content: ""; position: absolute; left: 0; right: 0; bottom: -.08in; height: .16in; background: radial-gradient(circle at .08in 0, transparent .08in, white .085in) repeat-x; background-size: .16in .16in; }
    .receipt img { width: 1.1in; margin-bottom: .18in; }
    .receipt h3 { font-size: .24in; margin-bottom: .18in; }
    .receipt table { font-size: .13in; margin: .14in 0; }
    .receipt th { text-transform: none; width: 1.1in; color: #666; }
    .receipt td { text-align: left; }
    .receipt button { width: 100%; border: 0; background: #ed1b2f; color: white; border-radius: .06in; padding: .13in; font-weight: 700; margin-top: .15in; }
    .email-note { font-size: .13in; color: #666; margin-top: .16in; }
    .closing-grid { display: grid; grid-template-columns: 5.8in 1fr; gap: .7in; align-items: center; height: 6.5in; }
    .delivery-list { display: grid; gap: .16in; }
    .delivery-list article { border: .012in solid #ddd6bd; border-radius: .1in; padding: .2in; background: white; }
    .delivery-list strong { display: block; color: #ed1b2f; font-size: .2in; margin-bottom: .06in; }
    .delivery-list span { font-size: .17in; }
    .footer-brand { position: absolute; left: .72in; bottom: .42in; display: flex; align-items: center; gap: .18in; font-weight: 700; }
    .footer-brand img { width: 1in; }
  </style>
</head>
<body>
${slides.join('\n')}
</body>
</html>`;

const htmlPath = path.join(outDir, 'entrega-final-donaciones.html');
fs.writeFileSync(htmlPath, html);
console.log(htmlPath);
