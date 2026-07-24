<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Donaciones | Casa Ronald McDonald Guatemala</title>
    <link rel="icon" href="/assets/donaciones/favicon-32.png" sizes="32x32">
    <link rel="icon" href="/assets/donaciones/favicon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/assets/donaciones/favicon-192.png">
    <style>
        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-RegularWEB.woff2") format("woff2");
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Display";
            src: url("/assets/donaciones/AudreyDisplay-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --cream: #fffde9;
            --red: #ed1c29;
            --black: #050505;
            --gray: #8f8f8f;
            --soft-gray: #e9e9e9;
            --lavender: #cac4ff;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
            --container: 1510px;
            --wide-container: 1840px;
            --container-gutter: clamp(18px, 3.2vw, 64px);
            --fs-primary: 58px;
            --fs-section-title: 40px;
            --fs-secondary: 32px;
            --fs-text: 21px;
            --fs-accent: 21px;
            --fs-button: 22px;
            --fs-footer-feature: 24px;
            --fs-footer-heading: 18px;
            --fs-footer-link: 15px;
            --fs-legal: 12px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            background: var(--cream);
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--black);
            font-family: var(--font-text);
            letter-spacing: 0;
            overflow-x: hidden;
        }

        button,
        input,
        select {
            font: inherit;
        }

        input,
        select {
            color: var(--black);
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            width: min(calc(100% - (var(--container-gutter) * 2)), var(--wide-container));
            margin: 0 auto;
            padding: 52px 0 36px;
        }

        .brand {
            width: clamp(130px, 8.8vw, 175px);
            flex: 0 0 auto;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex: 0 0 auto;
        }

        .donate-shape {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 170px;
            height: 54px;
            padding: 0 24px;
            border: 0;
            background: transparent;
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
            z-index: 1;
        }

        .donate-shape::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--red);
            clip-path: polygon(1% 6%, 18% 4%, 44% 3%, 70% 3%, 99% 7%, 98% 97%, 70% 94%, 36% 94%, 2% 98%);
            z-index: -1;
        }

        .donate-shape .heart {
            width: 24px;
            height: 21px;
            margin-right: 13px;
            transform: translateY(1px);
        }

        .back-home-button {
            min-width: 240px;
            padding: 0 30px;
            font-size: var(--fs-button);
            white-space: nowrap;
        }

        .hero {
            width: min(calc(100% - (var(--container-gutter) * 2)), var(--container));
            margin: 54px auto 0;
            padding: 0;
            display: grid;
            grid-template-columns: 1.01fr 1fr;
            gap: clamp(48px, 5.2vw, 92px);
            align-items: start;
        }

        .hero > * {
            min-width: 0;
        }

        .hero-media {
            padding-top: 34px;
        }

        .family-photo {
            width: 100%;
            aspect-ratio: 1.327 / 1;
            object-fit: cover;
            object-position: center;
            border-radius: 25px 35px 24px 23px;
            -webkit-mask-image: url("/assets/donaciones/photo-mask-float.svg");
            mask-image: url("/assets/donaciones/photo-mask-float.svg");
            -webkit-mask-size: 100% 100%;
            mask-size: 100% 100%;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
        }

        .donation-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            --form-title-size: 38px;
            --form-section-title-size: 22px;
            --form-text-size: 14px;
            --form-label-size: 14px;
            --form-control-size: 14px;
            --form-small-size: 10px;
            --form-control-height: 46px;
            --form-large-control-height: 50px;
            --form-step-number-size: 22px;
        }

        h1 {
            margin: 0;
            max-width: 770px;
            font-family: var(--font-display);
            font-size: var(--form-title-size);
            line-height: 1em;
            font-weight: 700;
            overflow-wrap: break-word;
        }

        .hero-subtitle {
            max-width: 690px;
            margin: 12px 0 0;
            font-family: var(--font-text);
            font-size: calc(var(--form-title-size) * 0.48);
            font-weight: 400;
            line-height: 1.18em;
            color: var(--black);
            overflow-wrap: break-word;
        }

        .steps {
            display: flex;
            justify-content: center;
            gap: clamp(36px, 3.8vw, 73px);
            margin: 24px 0 31px;
        }

        .step {
            display: grid;
            justify-items: center;
            gap: 12px;
            color: #6d6d6d;
            font-weight: 700;
            font-size: var(--form-small-size);
            line-height: 1.3em;
        }

        .step-number {
            display: grid;
            place-items: center;
            width: var(--form-step-number-size);
            height: var(--form-step-number-size);
            border-radius: 50%;
            background: #cfcfcf;
            color: #777;
            font-size: 11px;
            line-height: 1;
        }

        .step.is-active {
            color: var(--red);
        }

        .step.is-active .step-number {
            background: var(--red);
            color: #fff;
        }

        .field-label {
            display: block;
            margin: 0 0 12px;
            font-size: var(--form-label-size);
            font-weight: 700;
            line-height: 1.3em;
            letter-spacing: 0;
        }

        .form-step {
            display: none;
        }

        .form-step.is-active {
            display: block;
        }

        .donation-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            margin-bottom: 20px;
            padding: 5px;
            background: #e8e8e8;
            border-radius: 6px;
        }

        .donation-tab {
            height: var(--form-control-height);
            border: 1px solid #d0d0d0;
            border-radius: 5px;
            background: #f7f7f7;
            color: #9d9d9d;
            font-size: var(--form-control-size);
            font-weight: 700;
            line-height: 1em;
        }

        .donation-tab.active {
            border-color: var(--red);
            background: var(--red);
            color: #fff;
        }

        .monthly-note {
            display: none;
            margin: -10px 0 16px;
            color: #6a6a6a;
            font-size: var(--form-small-size);
            font-weight: 700;
        }

        .monthly-note.show {
            display: block;
        }

        .duration-field {
            display: none;
            margin: -7px 0 23px;
        }

        .duration-field.show {
            display: grid;
            gap: 8px;
        }

        .duration-field label {
            font-family: var(--font-display);
            font-size: 20px;
            font-weight: 700;
            line-height: 1.1em;
        }

        .duration-select {
            width: 100%;
            height: 48px;
            border: 2px solid #0064d9;
            border-radius: 6px;
            background: #fffef2;
            padding: 0 20px;
            font-size: 16px;
            line-height: 1.2em;
            outline: 0;
        }

        .amount-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 10px;
        }

        .amount-button,
        .custom-amount-wrap {
            height: var(--form-large-control-height);
            border: 2px solid var(--red);
            border-radius: 5px;
            background: transparent;
            color: var(--red);
            font-size: var(--form-control-size);
            font-weight: 700;
            line-height: 1.3em;
            letter-spacing: 0;
        }

        .amount-button.active,
        .custom-amount-wrap.active {
            background: var(--red);
            color: #fff;
        }

        .custom-amount-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
        }

        .custom-amount-wrap:focus-within {
            outline: 2px solid rgba(237, 28, 41, 0.24);
            outline-offset: 2px;
        }

        .custom-amount-trigger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }

        .custom-amount-wrap.active .custom-amount-trigger {
            display: none;
        }

        .custom-amount-input-row {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            height: 100%;
            padding: 0 14px;
        }

        .custom-amount-wrap.active .custom-amount-input-row {
            display: flex;
        }

        .custom-amount {
            min-width: 0;
            width: 66px;
            border: 0;
            border-bottom: 2px solid #fff7d6;
            outline: 0;
            background: transparent;
            color: #fff;
            padding: 0 0 3px;
            font-size: var(--form-control-size);
            font-weight: 700;
            text-align: center;
        }

        .custom-amount::-webkit-outer-spin-button,
        .custom-amount::-webkit-inner-spin-button {
            margin: 0;
            -webkit-appearance: none;
        }

        .custom-amount {
            -moz-appearance: textfield;
        }

        .custom-amount::placeholder {
            color: #949494;
            opacity: 1;
        }

        .amount-impact-card {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            min-height: 64px;
            margin: 0 0 24px;
            padding: 7px 15px;
            border: 1px solid #ddd8bf;
            border-radius: 5px;
            background: rgba(255, 254, 242, 0.86);
            opacity: 1;
            transform: translateY(0);
        }

        .amount-impact-card.is-changing {
            animation: amountImpactFade 260ms ease both;
        }

        @keyframes amountImpactFade {
            0% {
                opacity: 0.28;
                transform: translateY(2px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .amount-impact-card img {
            width: 34px;
            height: 34px;
            object-fit: contain;
            flex: 0 0 34px;
        }

        .amount-impact-card p {
            margin: 0;
            color: var(--black);
            font-family: var(--font-text);
            font-size: calc(var(--form-text-size) + 2px);
            font-weight: 400;
            font-style: normal;
            line-height: 1.25em;
            text-align: center;
        }

        @media (prefers-reduced-motion: reduce) {
            .amount-impact-card {
                animation: none;
            }
        }

        .quetzal {
            color: #fff7d6;
            font-size: var(--form-control-size);
            font-weight: 700;
        }

        .next-button {
            width: 100%;
            height: var(--form-control-height);
            border: 0;
            border-radius: 5px;
            background: var(--red);
            color: #fff;
            font-size: var(--form-control-size);
            font-weight: 700;
            line-height: 1.3em;
            letter-spacing: 0;
        }

        .donate-now-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
        }

        .donate-now-button .button-heart {
            width: 18px;
            height: 16px;
            color: #fff7d6;
            flex: 0 0 auto;
        }

        .form-status {
            min-height: 24px;
            margin: 11px 0 0;
            color: var(--red);
            font-size: var(--form-small-size);
            font-weight: 700;
        }

        .step-heading {
            margin: 0 0 22px;
            padding-bottom: 16px;
            border-bottom: 1px solid #d8d8d8;
            color: #a6a6a6;
            font-family: var(--font-display);
            font-size: var(--form-section-title-size);
            font-weight: 700;
            line-height: 1.15em;
            text-transform: uppercase;
        }

        .personal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
        }

        .form-field {
            display: grid;
            gap: 7px;
        }

        .form-field.is-wide {
            grid-column: 1 / -1;
        }

        .form-field label {
            font-size: var(--form-label-size);
            font-weight: 700;
            line-height: 1.15em;
        }

        .form-input {
            width: 100%;
            height: var(--form-control-height);
            border: 1px solid #d1d1d1;
            border-radius: 5px;
            background: transparent;
            padding: 0 13px;
            font-size: var(--form-control-size);
            font-weight: 700;
            line-height: 1.2em;
            outline: 0;
        }

        .form-input::placeholder {
            color: #a8a8a8;
            opacity: 1;
        }

        .form-input:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 2px rgba(237, 28, 41, 0.14);
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 28px;
        }

        .secondary-button {
            width: 100%;
            height: var(--form-control-height);
            border: 0;
            border-radius: 5px;
            background: #efefef;
            color: #303030;
            font-size: var(--form-control-size);
            font-weight: 700;
            line-height: 1.3em;
        }

        .review-title {
            margin: 0 0 18px;
            font-family: var(--font-display);
            font-size: var(--form-section-title-size);
            line-height: 1.15em;
            font-weight: 700;
        }

        .review-card {
            background: #fff;
            border-radius: 6px;
            padding: 25px 28px 29px;
            font-size: var(--form-label-size);
            line-height: 1.42em;
        }

        .review-card p {
            margin: 0 0 14px;
        }

        .review-card p:last-child {
            margin-bottom: 0;
        }

        .review-card strong {
            font-weight: 700;
        }

        .review-divider {
            height: 1px;
            margin: 18px 0 12px;
            background: #aaa;
        }

        .checkout-note {
            margin: 34px 0 0;
            color: #666;
            font-size: var(--form-label-size);
            line-height: 1.35em;
        }

        .save-note {
            color: #6d6d6d;
        }

        .info-section {
            width: min(calc(100% - (var(--container-gutter) * 2)), var(--container));
            margin: 158px auto 0;
            padding: 0 0 74px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(60px, 8vw, 160px);
            font-size: var(--fs-text);
            line-height: 1.5em;
            letter-spacing: 0;
        }

        .info-section p {
            margin: 0;
            max-width: 690px;
        }

        .info-section strong {
            font-weight: 700;
        }

        .included {
            max-width: 650px;
        }

        .included-title {
            margin-bottom: 18px;
        }

        .included ul {
            margin: 0;
            padding-left: 1.5em;
        }

        .site-footer {
            position: relative;
            background: var(--lavender);
            margin-top: 0;
            padding: 136px 52px 56px;
            overflow: hidden;
        }

        .site-footer::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            height: 56px;
            background: var(--cream);
            clip-path: polygon(0 0, 100% 0, 100% 75%, 72% 45%, 47% 38%, 22% 48%, 0 73%);
        }

        .footer-top {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            gap: 48px;
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 0 auto 125px;
        }

        .footer-logo {
            width: clamp(260px, 21vw, 430px);
        }

        .quick-links {
            display: grid;
            gap: 14px;
            justify-self: center;
            font-family: var(--font-display);
            font-size: var(--fs-footer-feature);
            line-height: 1.3em;
            font-weight: 700;
        }

        .footer-donate {
            justify-self: end;
        }

        .footer-donate .donate-shape {
            min-width: 190px;
            height: 61px;
            font-size: var(--fs-button);
        }

        .footer-links {
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 1.05fr 1fr;
            gap: clamp(46px, 7vw, 130px);
        }

        .footer-col {
            display: grid;
            align-content: start;
            gap: 30px;
        }

        .footer-group {
            display: grid;
            gap: 22px;
        }

        .footer-heading {
            margin: 0 0 22px;
            font-family: var(--font-display);
            font-size: var(--fs-footer-heading);
            line-height: 1.3em;
            font-weight: 700;
            letter-spacing: 0;
        }

        .footer-list {
            display: grid;
            gap: 22px;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: var(--fs-footer-link);
            line-height: 1.3em;
        }

        .legal-row {
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 145px auto 0;
            display: grid;
            grid-template-columns: 1fr 1.25fr auto;
            align-items: end;
            gap: 58px;
        }

        .legal {
            margin: 0;
            font-size: var(--fs-legal);
            line-height: 1.3em;
        }

        .badges {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 42px;
        }

        .badges img:first-child {
            width: clamp(190px, 11vw, 300px);
        }

        .badges img:last-child {
            width: clamp(86px, 5.6vw, 132px);
        }

        @media (max-width: 1180px) {
            :root {
                --fs-primary: 62px;
                --fs-text: 21px;
                --fs-accent: 21px;
                --fs-button: 21px;
                --fs-footer-feature: 21px;
                --fs-footer-heading: 21px;
                --fs-footer-link: 14px;
                --fs-legal: 11px;
            }

            .site-header {
                padding: 34px 28px 20px;
            }

            .hero {
                margin-top: 36px;
                grid-template-columns: 1fr;
                gap: 42px;
                padding-inline: 28px;
            }

            .hero-media {
                padding-top: 0;
                order: 2;
            }

            .donation-panel {
                order: 1;
            }

            h1 {
                max-width: 760px;
            }

            .hero-subtitle {
                max-width: 680px;
            }

            .info-section {
                margin-top: 90px;
                padding-inline: 28px;
                grid-template-columns: 1fr;
                gap: 34px;
            }

            .footer-top,
            .footer-links,
            .legal-row {
                grid-template-columns: 1fr 1fr;
            }

            .footer-donate {
                justify-self: start;
            }

            .legal-row {
                align-items: start;
            }

            .badges {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }
        }

        @media (max-width: 760px) {
            :root {
                --fs-primary: 36px;
                --fs-section-title: 30px;
                --fs-secondary: 24px;
                --fs-text: 20px;
                --fs-accent: 19px;
                --fs-button: 18px;
                --fs-footer-feature: 19px;
                --fs-footer-heading: 19px;
                --fs-footer-link: 14px;
                --fs-legal: 10px;
            }

            .site-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                width: 100%;
                padding: 22px 18px 10px;
            }

            .brand {
                width: 118px;
            }

            .header-actions {
                flex: 0 0 auto;
            }

            .back-home-button {
                min-width: 168px;
                height: 44px;
                padding: 0 14px;
                font-size: 13px;
            }

            .hero {
                display: flex;
                flex-direction: column;
                width: 100%;
                margin-top: 22px;
                padding-inline: 18px;
                overflow: hidden;
            }

            .donation-panel,
            .donation-tabs,
            .amount-grid,
            .next-button,
            h1 {
                width: 100%;
                max-width: 100%;
            }

            .donation-panel {
                --form-title-size: 24px;
                --form-section-title-size: 16px;
                --form-text-size: 12px;
                --form-label-size: 12px;
                --form-control-size: 12px;
                --form-small-size: 10px;
                --form-control-height: 40px;
                --form-large-control-height: 40px;
                --form-step-number-size: 18px;
            }

            h1 {
                max-width: 100%;
                font-size: var(--form-title-size);
            }

            .hero-subtitle {
                max-width: 100%;
                font-size: 16px;
            }

            .steps {
                gap: 20px;
                margin: 18px 0 22px;
            }

            .step {
                gap: 7px;
                font-size: var(--form-small-size);
            }

            .step-number {
                width: var(--form-step-number-size);
                height: var(--form-step-number-size);
                font-size: 11px;
            }

            .field-label {
                font-size: var(--form-label-size);
            }

            .donation-tabs {
                grid-template-columns: 1fr;
            }

            .donation-tab {
                height: var(--form-control-height);
            }

            .amount-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                margin-bottom: 18px;
            }

            .custom-amount-wrap {
                grid-column: 1 / -1;
                justify-self: center;
                width: calc((100% - 8px) / 2);
            }

            .amount-button,
            .custom-amount-wrap {
                height: var(--form-large-control-height);
            }

            .next-button {
                height: var(--form-control-height);
            }

            .duration-field {
                margin-bottom: 18px;
            }

            .duration-field label {
                font-size: 16px;
            }

            .duration-select {
                height: 41px;
                padding: 0 12px;
                font-size: 13px;
            }

            .step-heading {
                margin-bottom: 18px;
                padding-bottom: 16px;
            }

            .personal-grid,
            .form-actions {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .form-input {
                height: var(--form-control-height);
                padding: 0 11px;
            }

            .form-actions {
                margin-top: 23px;
            }

            .secondary-button {
                height: var(--form-control-height);
            }

            .review-card {
                padding: 22px 14px 25px;
                font-size: var(--form-label-size);
            }

            .review-card p {
                margin-bottom: 16px;
            }

            .checkout-note {
                margin-top: 23px;
            }

            .info-section {
                margin-top: 64px;
                padding: 0 18px 60px;
                font-size: var(--fs-text);
                overflow: hidden;
            }

            .site-footer {
                width: 100%;
                max-width: 100%;
                padding: 94px 18px 44px;
            }

            .footer-top {
                grid-template-columns: 1fr;
                gap: 34px;
                width: 100%;
                margin-bottom: 72px;
            }

            .quick-links {
                justify-self: start;
            }

            .footer-links {
                grid-template-columns: 1fr;
                gap: 48px;
                width: 100%;
            }

            .legal-row {
                grid-template-columns: 1fr;
                gap: 24px;
                width: 100%;
                margin-top: 72px;
            }

            .badges {
                gap: 24px;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 600px) {
            .hero,
            .info-section {
                max-width: 390px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 420px) {
            .steps {
                justify-content: space-between;
                gap: 10px;
            }

            .amount-grid {
                grid-template-columns: 1fr;
            }

            .custom-amount-wrap {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header class="site-header" aria-label="Encabezado principal">
        <a href="/" class="brand" aria-label="Casa Ronald McDonald Guatemala">
            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
        </a>

        <div class="header-actions">
            <a href="https://casaronaldmcdonald.org.gt/" class="donate-shape back-home-button">Regresar al inicio</a>
        </div>
    </header>

    <main>
        <section class="hero" id="donar" aria-label="Formulario de donacion">
            <div class="hero-media">
                <img class="family-photo" src="/assets/donaciones/familia.webp" alt="Familia beneficiada por Casa Ronald McDonald">
            </div>

            <form class="donation-panel" id="donation-form" novalidate>
                <h1>Tu donación ayuda a mantener a las familias unidas cerca del hospital.</h1>
                <p class="hero-subtitle">Cada aporte permite que un niño enfermo tenga a su familia cerca mientras recibe tratamiento.</p>

                <div class="steps" aria-label="Pasos del formulario">
                    <div class="step is-active" data-step-indicator="1" aria-current="step">
                        <span class="step-number">1</span>
                        <span>Monto</span>
                    </div>
                    <div class="step" data-step-indicator="2">
                        <span class="step-number">2</span>
                        <span>Datos</span>
                    </div>
                    <div class="step" data-step-indicator="3">
                        <span class="step-number">3</span>
                        <span>Resumen</span>
                    </div>
                </div>

                <section class="form-step is-active" data-step="1" aria-label="Paso 1 monto">
                    <label class="field-label">¿Cuánto quieres donar?*</label>

                    <div class="donation-tabs" role="tablist" aria-label="Tipo de donacion">
                        <button type="button" class="donation-tab active" data-type="single" role="tab" aria-selected="true">Donación única</button>
                        <button type="button" class="donation-tab" data-type="monthly" role="tab" aria-selected="false">Mensual</button>
                    </div>

                    <p class="monthly-note" id="monthly-note">Selecciona el monto mensual que deseas donar.</p>

                    <div class="amount-grid" aria-label="Montos sugeridos">
                        @foreach($amountOptions as $index => $amountOption)
                            <button type="button" class="amount-button @if($index === 0 && ! $donation) active @endif" data-amount="{{ (float) $amountOption->amount }}">
                                {{ $amountOption->label }}
                            </button>
                        @endforeach
                        <label class="custom-amount-wrap" id="custom-amount-wrap">
                            <span class="custom-amount-trigger">Otro</span>
                            <span class="custom-amount-input-row">
                                <span class="quetzal">Q</span>
                                <input class="custom-amount" id="custom-amount" name="custom_amount" type="number" min="1" step="1" inputmode="numeric" aria-label="Otro monto">
                            </span>
                        </label>
                    </div>

                    <div class="amount-impact-card" aria-live="polite">
                        <img data-impact-icon src="/assets/donation-impact-icons/our-impact.svg" alt="">
                        <p data-impact-text>Haz posible que ninguna familia enfrente sola la enfermedad de un hijo.</p>
                    </div>

                    <div class="duration-field" id="duration-field">
                        <label for="donation-duration">¿Por cuántos meses quieres donar?</label>
                        <select class="duration-select" id="donation-duration" name="donation_duration">
                            @foreach($recurrenceOptions as $recurrence)
                                <option value="{{ $recurrence->key }}" @selected($recurrence->key === 'until_cancelled')>{{ $recurrence->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="next-button" type="button" data-next-step="2">Siguiente</button>
                </section>

                <section class="form-step" data-step="2" aria-label="Paso 2 datos personales">
                    <h2 class="step-heading">Datos personales</h2>

                    <div class="personal-grid">
                        <div class="form-field">
                            <label for="first_name">Nombre*</label>
                            <input class="form-input" id="first_name" name="first_name" type="text" autocomplete="given-name" placeholder="Nombre" required>
                        </div>

                        <div class="form-field">
                            <label for="first_last_name">Primer apellido*</label>
                            <input class="form-input" id="first_last_name" name="first_last_name" type="text" autocomplete="family-name" placeholder="Primer apellido" required>
                        </div>

                        <div class="form-field">
                            <label for="second_last_name">Segundo apellido*</label>
                            <input class="form-input" id="second_last_name" name="second_last_name" type="text" placeholder="Segundo apellido" required>
                        </div>

                        <div class="form-field">
                            <label for="nit">NIT / CF (Escribir sin guión)*</label>
                            <input class="form-input" id="nit" name="nit" type="text" inputmode="text" placeholder="NIT / CF" required>
                        </div>

                        <div class="form-field">
                            <label for="email">Email*</label>
                            <input class="form-input" id="email" name="email" type="email" autocomplete="email" placeholder="correo@ejemplo.com" required>
                        </div>

                        <div class="form-field">
                            <label for="phone">Teléfono*</label>
                            <input class="form-input" id="phone" name="phone" type="tel" autocomplete="tel" placeholder="+502 0000 0000" required>
                        </div>

                        <div class="form-field is-wide">
                            <label for="address">Dirección*</label>
                            <input class="form-input" id="address" name="address" type="text" autocomplete="street-address" placeholder="Calle, número, zona..." required>
                        </div>

                        <div class="form-field">
                            <label for="city">Ciudad*</label>
                            <input class="form-input" id="city" name="city" type="text" autocomplete="address-level2" placeholder="Ciudad" required>
                        </div>

                        <div class="form-field">
                            <label for="postal_code">Código postal*</label>
                            <input class="form-input" id="postal_code" name="postal_code" type="text" inputmode="numeric" autocomplete="postal-code" placeholder="01001" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="secondary-button" type="button" data-prev-step="1">Regresar</button>
                        <button class="next-button" type="button" data-next-step="3">Siguiente</button>
                    </div>
                </section>

                <section class="form-step" data-step="3" aria-label="Paso 3 resumen">
                    <h2 class="review-title">Revisa tu donación</h2>

                    <div class="review-card">
                        <p><strong>Monto:</strong> <span data-review="amount">Q50</span></p>
                        <p><strong>Tipo:</strong> <span data-review="type">Donación única</span></p>
                        <p><strong>Duración:</strong> <span data-review="duration">Única</span></p>

                        <div class="review-divider" aria-hidden="true"></div>

                        <p><strong>Nombre:</strong> <span data-review="name"></span></p>
                        <p><strong>Correo:</strong> <span data-review="email"></span></p>
                        <p><strong>Teléfono:</strong> <span data-review="phone"></span></p>
                        <p><strong>Dirección:</strong> <span data-review="address"></span></p>
                        <p><strong>NIT:</strong> <span data-review="nit"></span></p>
                    </div>

                    <p class="checkout-note">Al continuar, serás redirigido al checkout seguro para ingresar los datos de tu tarjeta.</p>

                    <div class="form-actions">
                        <button class="secondary-button" type="button" data-prev-step="2">Regresar</button>
                        <button class="next-button donate-now-button" type="submit">
                            <span>Donar ahora</span>
                            <svg class="button-heart" viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                                <path d="M16 27.2 13.8 25.1C6 18.1 1 13.5 1 7.9 1 3.3 4.6 0 9.1 0c2.6 0 5.1 1.2 6.9 3.2C17.8 1.2 20.3 0 22.9 0 27.4 0 31 3.3 31 7.9c0 5.6-5 10.2-12.8 17.2L16 27.2Z"/>
                            </svg>
                        </button>
                    </div>
                </section>

                <p class="form-status" id="form-status" aria-live="polite"></p>
            </form>
        </section>

        <section class="info-section" aria-label="Impacto de la donacion">
            <p>Con <strong>Q100</strong> regalas una noche en Casa Ronald McDonald para que un niño enfermo pueda continuar con sus tratamientos médicos cerca de su familia y del hospital.</p>

            <div class="included">
                <div class="included-title">Cada noche de hospedaje incluye:</div>
                <ul>
                    <li>hospedaje</li>
                    <li>tres tiempos de comida</li>
                    <li>kit de higiene personal</li>
                    <li>lavandería</li>
                    <li>y un lugar seguro cerca del hospital</li>
                </ul>
            </div>
        </section>
    </main>

    <footer class="site-footer" aria-label="Pie de pagina">
        <div class="footer-top">
            <img class="footer-logo" src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">

            <div class="quick-links">
                <a href="https://casaronaldmcdonald.org.gt/contactanos/">Contáctanos</a>
                <a href="https://casaronaldmcdonald.org.gt/historias/">Historias</a>
                <a href="https://casaronaldmcdonald.org.gt/eventos/">Eventos</a>
            </div>

            <div class="footer-donate">
                <a href="https://casaronaldmcdonald.org.gt/donar/" class="donate-shape">
                    <svg class="heart" viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                        <path d="M15.9 27.2C8.3 21.3 2 16.2 2 9.7 2 5.3 5.2 2 9.3 2c2.7 0 5.1 1.5 6.6 3.8C17.4 3.5 19.8 2 22.5 2 26.7 2 30 5.3 30 9.7c0 6.5-6.5 11.6-14.1 17.5Z"/>
                    </svg>
                    Donar
                </a>
            </div>
        </div>

        <div class="footer-links">
            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Sobre Nosotros</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestra-historia/">Nuestra historia</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestro-impacto/">Nuestro impacto</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestros-socios/">Nuestros socios</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestro-personal/">Nuestro personal</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestra-relacion-con-la-comunidad-medica/">Nuestra relación con la Comunidad Médica</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/junta-directiva/">Junta directiva</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/casa-ronald-mcdonald-y-mcdonalds/">Casa Ronald McDonald y McDonald’s</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/centro-de-medios-y-finanzas/">Centro de medios y finanzas</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/preguntas-frecuentes/">Preguntas Frecuentes</a></li>
                    </ul>
                </div>
            </section>

            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Nuestros Programas</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/casa-ronald-mcdonald/">Casa Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/sala-familiar-ronald-mcdonald/">Sala familiar Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/pases-por-dia-casa-ronald-mcdonald/">Pases por Día Casa Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/carrito-de-la-hospitalidad/">Carrito de la Hospitalidad</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/kit-de-higiene/">Kit de higiene</a></li>
                    </ul>
                </div>

                <div class="footer-group">
                    <h2 class="footer-heading">Involúcrate</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/involucrate/voluntariado/">Voluntariado</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/involucrate/voluntariado-corporativo/">Voluntariado Corporativo</a></li>
                    </ul>
                </div>
            </section>

            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Formas de Donar</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/lista-de-necesidades/">Lista de Necesidades</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/patrocina-una-habitacion/">Patrocina una habitación</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/conviertete-en-un-socio-corporativo/">Conviértete en un socio corporativo</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/dona-aqui/">Dona aquí</a></li>
                    </ul>
                </div>

                <div class="footer-group">
                    <h2 class="footer-heading">Eventos</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/el-amor-nos-une/">El Amor Nos Une</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/mcdia-feliz/">McDía Feliz</a></li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="legal-row">
            <p class="legal">© 2025 Ronald McDonald House Global. Las siguientes marcas registradas pertenecen a McDonald’s Corporation y sus afiliadas: McDonald’s, Ronald McDonald House, el logotipo de Ronald McDonald House, Ronald McDonald Family Room y Ronald McDonald Care Mobile.</p>
            <p class="legal">Ronald McDonald House Global está reconocida como entidad benéfica pública según la sección 509(a) del Código de Rentas Internas y cuenta con estatus 501(c)(3). Las donaciones a Ronald McDonald House Global son deducibles de impuestos. Los donantes deben consultar a su asesor fiscal sobre la deducibilidad. El EIN de Ronald McDonald House Global es 36-2934689.</p>
            <div class="badges">
                <img src="/assets/donaciones/bbb.png" alt="BBB Accredited Charity">
                <img src="/assets/donaciones/charity-navigator.png" alt="Charity Navigator Four-Star 2025">
            </div>
        </div>
    </footer>

    @php
        $savedDonation = $donation ? [
            'current_step' => $donation->current_step,
            'donation_type' => $donation->donation_type,
            'donation_duration' => $donation->donation_duration,
            'amount' => $donation->amount,
            'first_name' => $donation->first_name,
            'first_last_name' => $donation->first_last_name,
            'second_last_name' => $donation->second_last_name,
            'nit' => $donation->nit,
            'email' => $donation->email,
            'phone' => $donation->phone,
            'address' => $donation->address,
            'city' => $donation->city,
            'postal_code' => $donation->postal_code,
        ] : null;

        $amountOptionsPayload = $amountOptions->map(function ($option) {
            return [
                'amount' => (float) $option->amount,
                'label' => $option->label,
                'impactText' => $option->impact_text,
                'iconPath' => $option->icon_path,
            ];
        })->values();
    @endphp

    <script>
        const savedDonation = {!! json_encode($savedDonation, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
        const amountOptions = {!! json_encode($amountOptionsPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
        const customAmountImpact = {
            impactText: "Haz posible que ninguna familia enfrente sola la enfermedad de un hijo.",
            iconPath: "/assets/donation-impact-icons/our-impact.svg",
        };

        const form = document.getElementById("donation-form");
        const tabs = document.querySelectorAll(".donation-tab");
        const amountButtons = document.querySelectorAll(".amount-button");
        const customAmountWrap = document.getElementById("custom-amount-wrap");
        const customAmount = document.getElementById("custom-amount");
        const monthlyNote = document.getElementById("monthly-note");
        const durationField = document.getElementById("duration-field");
        const durationSelect = document.getElementById("donation-duration");
        const formStatus = document.getElementById("form-status");
        const impactCard = document.querySelector(".amount-impact-card");
        const impactIcon = document.querySelector("[data-impact-icon]");
        const impactText = document.querySelector("[data-impact-text]");
        const steps = document.querySelectorAll(".form-step");
        const stepIndicators = document.querySelectorAll("[data-step-indicator]");
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const presetAmounts = amountOptions.map((option) => Number(option.amount));
        const personalFields = [
            "first_name",
            "first_last_name",
            "second_last_name",
            "nit",
            "email",
            "phone",
            "address",
            "city",
            "postal_code",
        ];

        const durationLabels = @json($recurrenceOptions->pluck('name', 'key'));
        const durationKeys = Object.keys(durationLabels);
        const defaultDuration = durationLabels.until_cancelled ? "until_cancelled" : (durationKeys[0] || "");
        const savedDuration = savedDonation?.donation_duration;

        const state = {
            step: Number(savedDonation?.current_step || 1),
            donationType: savedDonation?.donation_type || "single",
            donationDuration: savedDuration && durationLabels[savedDuration] ? savedDuration : defaultDuration,
            amount: Number(savedDonation?.amount || presetAmounts[0] || 25),
            fields: {},
        };

        personalFields.forEach((field) => {
            state.fields[field] = savedDonation?.[field] || "";
        });

        [...amountOptions, customAmountImpact].forEach((impact) => {
            if (impact.iconPath) {
                const image = new Image();
                image.src = impact.iconPath;
            }
        });

        const money = (amount) => {
            const numeric = Number(amount || 0);
            return `Q${numeric.toLocaleString("en-US", {
                minimumFractionDigits: Number.isInteger(numeric) ? 0 : 2,
                maximumFractionDigits: 2,
            })}`;
        };

        const setStatus = (message = "", tone = "error") => {
            formStatus.textContent = message;
            formStatus.classList.toggle("save-note", tone === "note");
        };

        const progressUrl = "{{ route('donations.progress', [], false) }}";
        const checkoutUrl = "{{ route('donations.checkout', [], false) }}";

        const collectPayload = (step = state.step, status = "draft", validateStep = false, validationStep = step) => {
            personalFields.forEach((field) => {
                state.fields[field] = document.getElementById(field)?.value.trim() || "";
            });

            return {
                step,
                status,
                validate_step: validateStep,
                validation_step: validationStep,
                donation_type: state.donationType,
                donation_duration: state.donationType === "monthly" ? state.donationDuration : null,
                amount: state.amount,
                ...state.fields,
            };
        };

        const saveProgress = async (step = state.step, status = "draft", validateStep = false, validationStep = step) => {
            const response = await fetch(progressUrl, {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify(collectPayload(step, status, validateStep, validationStep)),
            });

            if (!response.ok) {
                const payload = await response.json().catch(() => ({}));
                const errors = payload.errors || {};
                const firstMessage = Object.values(errors).flat()[0] || payload.message || "No se pudo guardar la información.";
                throw new Error(firstMessage);
            }

            return response.json();
        };

        const updateStepUi = () => {
            steps.forEach((step) => {
                step.classList.toggle("is-active", Number(step.dataset.step) === state.step);
            });

            stepIndicators.forEach((indicator) => {
                const isActive = Number(indicator.dataset.stepIndicator) === state.step;
                indicator.classList.toggle("is-active", isActive);
                indicator.toggleAttribute("aria-current", isActive);
            });
        };

        const updateDonationControls = () => {
            tabs.forEach((tab) => {
                const isActive = tab.dataset.type === state.donationType;
                tab.classList.toggle("active", isActive);
                tab.setAttribute("aria-selected", String(isActive));
            });

            monthlyNote.classList.remove("show");
            durationField.classList.toggle("show", state.donationType === "monthly");
            durationSelect.value = state.donationDuration || defaultDuration;

            const isPreset = presetAmounts.includes(Number(state.amount));
            amountButtons.forEach((button) => {
                button.classList.toggle("active", isPreset && Number(button.dataset.amount) === Number(state.amount));
            });

            customAmount.value = isPreset ? "" : state.amount || "";
            customAmountWrap.classList.toggle("active", !isPreset);
            updateImpact();
        };

        let currentImpactKey = "";
        let impactAnimationTimer;

        const updateImpact = (animate = true) => {
            const selectedOption = amountOptions.find((option) => Number(option.amount) === Number(state.amount));
            const impact = selectedOption || customAmountImpact;
            const nextIcon = impact.iconPath || customAmountImpact.iconPath;
            const nextText = impact.impactText || customAmountImpact.impactText;
            const nextKey = `${nextIcon}|${nextText}`;

            if (nextKey === currentImpactKey) {
                return;
            }

            const applyImpact = () => {
                impactIcon.src = nextIcon;
                impactText.textContent = nextText;
                currentImpactKey = nextKey;
            };

            if (!animate || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
                applyImpact();
                impactCard.classList.remove("is-changing");
                return;
            }

            window.clearTimeout(impactAnimationTimer);
            impactCard.classList.remove("is-changing");
            void impactCard.offsetWidth;
            applyImpact();
            impactCard.classList.add("is-changing");
            impactAnimationTimer = window.setTimeout(() => {
                impactCard.classList.remove("is-changing");
            }, 280);
        };

        const updateInputs = () => {
            personalFields.forEach((field) => {
                const input = document.getElementById(field);
                if (input) {
                    input.value = state.fields[field] || "";
                }
            });
        };

        const updateReview = () => {
            const fullName = [state.fields.first_name, state.fields.first_last_name, state.fields.second_last_name]
                .filter(Boolean)
                .join(" ");
            const address = [state.fields.address, state.fields.city, state.fields.postal_code]
                .filter(Boolean)
                .join(", ");

            document.querySelector('[data-review="amount"]').textContent = money(state.amount);
            document.querySelector('[data-review="type"]').textContent = state.donationType === "monthly" ? "Mensual" : "Donación única";
            document.querySelector('[data-review="duration"]').textContent = state.donationType === "monthly"
                ? (durationLabels[state.donationDuration] || durationLabels[defaultDuration] || "Hasta cancelar")
                : "Única";
            document.querySelector('[data-review="name"]').textContent = fullName;
            document.querySelector('[data-review="email"]').textContent = state.fields.email;
            document.querySelector('[data-review="phone"]').textContent = state.fields.phone;
            document.querySelector('[data-review="address"]').textContent = address;
            document.querySelector('[data-review="nit"]').textContent = state.fields.nit;
        };

        const validateAmount = () => {
            if (!state.amount || Number(state.amount) < 1) {
                setStatus("Ingresa un monto válido para continuar.");
                customAmount.focus();
                return false;
            }

            if (state.donationType === "monthly" && !state.donationDuration) {
                setStatus("Selecciona por cuántos meses quieres donar.");
                durationSelect.focus();
                return false;
            }

            return true;
        };

        const validatePersonalData = () => {
            for (const field of personalFields) {
                const input = document.getElementById(field);

                if (!input.value.trim()) {
                    setStatus("Completa todos los campos obligatorios para continuar.");
                    input.focus();
                    return false;
                }

                if (input.type === "email" && !input.checkValidity()) {
                    setStatus("Ingresa un correo válido para continuar.");
                    input.focus();
                    return false;
                }
            }

            return true;
        };

        const goToStep = async (nextStep, validateStep = true) => {
            setStatus("");

            if (state.step === 1 && validateStep && !validateAmount()) {
                return;
            }

            if (state.step === 2 && validateStep && !validatePersonalData()) {
                return;
            }

            try {
                await saveProgress(nextStep, "draft", validateStep, state.step);
                state.step = nextStep;
                updateReview();
                updateStepUi();
                setStatus("Información guardada.", "note");
                form.scrollIntoView({ behavior: "smooth", block: "start" });
            } catch (error) {
                setStatus(error.message);
            }
        };

        let autosaveTimer;
        const queueAutosave = () => {
            window.clearTimeout(autosaveTimer);
            autosaveTimer = window.setTimeout(async () => {
                try {
                    await saveProgress(state.step, "draft", false);
                    setStatus("Cambios guardados.", "note");
                } catch (error) {
                    setStatus("No se pudieron guardar los cambios automáticamente.");
                }
            }, 650);
        };

        tabs.forEach((tab) => {
            tab.addEventListener("click", () => {
                state.donationType = tab.dataset.type;
                if (state.donationType === "monthly" && !state.donationDuration) {
                    state.donationDuration = defaultDuration;
                }
                updateDonationControls();
                setStatus("");
                queueAutosave();
            });
        });

        durationSelect.addEventListener("change", () => {
            state.donationDuration = durationSelect.value;
            updateReview();
            setStatus("");
            queueAutosave();
        });

        amountButtons.forEach((button) => {
            button.addEventListener("click", () => {
                state.amount = Number(button.dataset.amount);
                updateDonationControls();
                setStatus("");
                queueAutosave();
            });
        });

        customAmountWrap.addEventListener("click", () => {
            if (!customAmountWrap.classList.contains("active")) {
                state.amount = Number(customAmount.value) || 0;
                amountButtons.forEach((item) => item.classList.remove("active"));
                customAmountWrap.classList.add("active");
                updateImpact();
                setStatus("");
                window.setTimeout(() => customAmount.focus(), 0);
            }
        });

        customAmount.addEventListener("input", () => {
            state.amount = Number(customAmount.value);
            amountButtons.forEach((item) => item.classList.remove("active"));
            customAmountWrap.classList.add("active");
            updateImpact();
            setStatus("");
            queueAutosave();
        });

        personalFields.forEach((field) => {
            document.getElementById(field).addEventListener("input", () => {
                state.fields[field] = document.getElementById(field).value.trim();
                updateReview();
                setStatus("");
                queueAutosave();
            });
        });

        document.querySelectorAll("[data-next-step]").forEach((button) => {
            button.addEventListener("click", () => goToStep(Number(button.dataset.nextStep)));
        });

        document.querySelectorAll("[data-prev-step]").forEach((button) => {
            button.addEventListener("click", async () => {
                await goToStep(Number(button.dataset.prevStep), false);
            });
        });

        form.addEventListener("submit", async (event) => {
            event.preventDefault();
            setStatus("");

            if (!validateAmount() || !validatePersonalData()) {
                return;
            }

            try {
                await saveProgress(3, "pending_payment", true);
                window.location.href = checkoutUrl;
            } catch (error) {
                setStatus(error.message);
            }
        });

        state.step = Math.min(Math.max(state.step, 1), 3);
        updateInputs();
        updateDonationControls();
        updateImpact(false);
        updateReview();
        updateStepUi();
    </script>
</body>
</html>
