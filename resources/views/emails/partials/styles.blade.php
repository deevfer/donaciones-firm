<style>
    body {
        margin: 0;
        background: #f4f4f6;
        color: #15171f;
        font-family: Arial, sans-serif;
    }

    .email-shell {
        width: 100%;
        background: #f4f4f6;
        padding: 28px 0;
    }

    .receipt {
        width: min(390px, calc(100% - 32px));
        margin: 0 auto;
        background: #fff;
        border-radius: 14px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(24, 34, 52, .12);
    }

    .receipt::before,
    .receipt::after {
        content: "";
        position: absolute;
        top: 132px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #f4f4f6;
        z-index: 2;
    }

    .receipt::before {
        left: -9px;
    }

    .receipt::after {
        right: -9px;
    }

    .receipt-bottom {
        height: 15px;
        background:
            radial-gradient(circle at 8px 0, transparent 8px, #fff 9px) repeat-x;
        background-size: 18px 15px;
    }

    .email-header {
        padding: 28px 24px 20px;
        text-align: center;
    }

    .email-logo {
        width: 132px;
        max-width: 132px;
        margin: 0 auto 18px;
        display: block;
    }

    h1 {
        margin: 0;
        font-size: 21px;
        line-height: 1.2;
        font-weight: 800;
        color: #17181f;
    }

    .intro {
        margin: 10px auto 0;
        max-width: 300px;
        color: #687080;
        font-size: 13px;
        line-height: 1.45;
    }

    .divider {
        border: 0;
        border-top: 1px dashed #d9dde5;
        margin: 0 0 16px;
    }

    .email-body {
        padding: 0 24px 26px;
    }

    .section-title {
        margin: 0 0 10px;
        color: #17181f;
        font-size: 14px;
        line-height: 1.2;
        font-weight: 800;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 0 18px;
    }

    .detail-table th,
    .detail-table td,
    .detail-table .colon {
        padding: 6px 0;
        vertical-align: top;
        font-size: 13px;
        line-height: 1.35;
    }

    .detail-table th {
        width: 43%;
        color: #667085;
        font-weight: 400;
        text-align: left;
    }

    .detail-table .colon {
        width: 18px;
        color: #15171f;
        text-align: center;
    }

    .detail-table td {
        color: #15171f;
        font-weight: 700;
        text-align: left;
        overflow-wrap: anywhere;
    }

    .amount {
        color: #15171f;
        font-weight: 800;
    }

    .status-pill {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 999px;
        background: #2fb85a;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
    }

    .button {
        display: block;
        margin: 16px 0 0;
        padding: 14px 18px;
        border: 1px solid #dde2ea;
        border-radius: 12px;
        background: #f7f9fc;
        color: #15171f !important;
        font-size: 14px;
        font-weight: 800;
        text-align: center;
        text-decoration: none;
    }

    .button-danger {
        background: #ed1c29;
        border-color: #ed1c29;
        color: #fff !important;
    }

    .footer-note {
        margin: 16px 0 0;
        color: #7a8190;
        font-size: 11px;
        line-height: 1.45;
        text-align: center;
    }
</style>
