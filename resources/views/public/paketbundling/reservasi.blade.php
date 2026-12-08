@extends('public.layouts.app')
@section('title', 'Reservasi Paket Outing - Noyo Gimbal')
@section('content')
<style>

    :root {
        --payment-bg: #0a0a0a;
        --payment-secondary: #151515;
        --payment-soft: #1a1a1a;
        --payment-card: #121212;

        --payment-text: #f8f4ed;
        --payment-text-secondary: #d4c9b5;
        --payment-muted: #a89988;
        --payment-dim: #7a6f62;

        --payment-gold: #e2c997;
        --payment-gold-hover: #d4b384;
        --payment-gold-dark: #b89a6e;

        --payment-border: rgba(226, 201, 151, .15);
        --payment-border-soft: rgba(255, 255, 255, .06);
        --payment-border-strong: rgba(226, 201, 151, .30);

        --payment-danger: #d98276;

        --payment-shadow: 0 20px 60px rgba(0, 0, 0, .40);
        --payment-shadow-hover: 0 25px 70px rgba(0, 0, 0, .50);

        --payment-radius-lg: 28px;
        --payment-radius-md: 16px;
        --payment-radius-sm: 12px;
        --payment-radius-full: 999px;

        --payment-transition: .25s cubic-bezier(.4, 0, .2, 1);
    }

    .payment-page,
    .payment-page *,
    .payment-modal-overlay,
    .payment-modal-overlay * {
        box-sizing: border-box;
    }

    .payment-page {
        width: 100%;
        min-width: 0;
        min-height: 100vh;
        padding: 118px 0 90px;
        color: var(--payment-text);
        background:
            radial-gradient(
                circle at 88% 4%,
                rgba(226, 201, 151, .075),
                transparent 25%
            ),
            radial-gradient(
                circle at 8% 50%,
                rgba(226, 201, 151, .035),
                transparent 24%
            ),
            var(--payment-bg);
        overflow-x: clip;
    }

    .payment-container {
        width: min(1280px, calc(100% - 64px));
        min-width: 0;
        margin: 0 auto;
    }

    .payment-heading {
        margin-bottom: 34px;
    }

    .payment-title {
        margin: 0;
        color: var(--payment-text);
        font-family: "Playfair Display", Georgia, serif;
        font-size: clamp(48px, 6vw, 76px);
        font-weight: 600;
        line-height: 1.02;
        letter-spacing: -.04em;
        text-wrap: balance;
    }

    .payment-description {
        max-width: 760px;
        margin: 16px 0 0;
        color: var(--payment-text-secondary);
        font-size: 17px;
        line-height: 1.8;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
        gap: 26px;
        align-items: start;
    }

    .payment-panel {
        min-width: 0;
        overflow: visible;
        border: 1px solid var(--payment-border);
        border-radius: var(--payment-radius-lg);
        background:
            linear-gradient(
                145deg,
                rgba(255, 255, 255, .025),
                rgba(255, 255, 255, .01)
            ),
            var(--payment-card);
        box-shadow: 0 12px 36px rgba(0, 0, 0, .22);
    }

    .payment-panel:hover {
        border-color: rgba(226, 201, 151, .20);
    }

    .payment-panel-header {
        padding: 28px 30px 22px;
        border-bottom: 1px solid var(--payment-border-soft);
        background: rgba(255, 255, 255, .012);
    }

    .payment-panel-title {
        margin: 0;
        color: var(--payment-text);
        font-family: "Playfair Display", Georgia, serif;
        font-size: 24px;
        line-height: 1.25;
        font-weight: 600;
    }

    .payment-panel-subtitle {
        max-width: 720px;
        margin: 8px 0 0;
        color: var(--payment-muted);
        font-size: 15px;
        line-height: 1.75;
    }

    .payment-panel-body {
        padding: 30px;
    }

    .payment-alert {
        margin-bottom: 24px;
        padding: 16px 18px;
        border: 1px solid rgba(217, 130, 118, .23);
        border-radius: var(--payment-radius-sm);
        background: rgba(217, 130, 118, .055);
        color: #dfa69e;
        font-size: 15px;
        line-height: 1.7;
    }

    .payment-form-group {
        margin-bottom: 24px;
    }

    .payment-label {
        display: block;
        margin-bottom: 10px;
        color: var(--payment-text-secondary);
        font-size: 16px;
        font-weight: 800;
        line-height: 1.4;
    }

    .payment-label span {
        color: var(--payment-gold);
    }

    .payment-input {
        width: 100%;
        min-height: 56px;
        padding: 0 17px;
        border: 1px solid var(--payment-border);
        border-radius: 14px;
        outline: none;
        background: #0f0f0f;
        color: var(--payment-text);
        font: inherit;
        font-size: 16px;
        line-height: 1.4;
        transition:
            border-color var(--payment-transition),
            background var(--payment-transition),
            box-shadow var(--payment-transition);
    }

    .payment-input::placeholder {
        color: #756b60;
    }

    .payment-input:hover {
        background: #111111;
        border-color: rgba(226, 201, 151, .21);
    }

    .payment-input:focus {
        border-color: var(--payment-gold-dark);
        background: #111111;
        box-shadow: 0 0 0 4px rgba(226, 201, 151, .09);
    }

    .payment-input:invalid:not(:placeholder-shown) {
        border-color: rgba(217, 130, 118, .50);
    }

    .payment-error {
        margin-top: 8px;
        color: var(--payment-danger);
        font-size: 14px;
        line-height: 1.5;
    }

    .payment-hint {
        margin-top: 8px;
        color: var(--payment-dim);
        font-size: 14px;
        line-height: 1.65;
    }

    .payment-method-heading {
        margin: 30px 0 13px;
        color: var(--payment-text-secondary);
        font-size: 16px;
        font-weight: 800;
    }

    .payment-method-card {
        position: relative;
        min-height: 124px;
        padding: 21px;
        border: 1px solid var(--payment-gold);
        border-radius: var(--payment-radius-md);
        background:
            linear-gradient(
                145deg,
                rgba(226, 201, 151, .09),
                rgba(226, 201, 151, .035)
            );
        box-shadow:
            inset 0 0 0 1px rgba(226, 201, 151, .06),
            0 10px 30px rgba(0, 0, 0, .12);
    }

    .payment-method-check {
        position: absolute;
        top: 17px;
        right: 17px;
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: var(--payment-gold);
        color: var(--payment-bg);
    }

    .payment-method-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        margin-bottom: 12px;
        border: 1px solid rgba(226, 201, 151, .20);
        border-radius: 12px;
        color: var(--payment-gold);
        background: #0d0d0d;
    }

    .payment-method-icon svg {
        width: 21px;
        height: 21px;
    }

    .payment-method-name {
        color: var(--payment-text);
        font-size: 17px;
        line-height: 1.35;
        font-weight: 800;
    }

    .payment-method-description {
        max-width: 700px;
        margin-top: 5px;
        color: var(--payment-muted);
        font-size: 14px;
        line-height: 1.65;
    }

    .payment-guide {
        margin-top: 20px;
        padding: 22px;
        border: 1px solid var(--payment-border);
        border-radius: var(--payment-radius-md);
        background: var(--payment-secondary);
    }

    .payment-guide-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
    }

    .payment-guide-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(226, 201, 151, .23);
        border-radius: 12px;
        color: var(--payment-gold);
        background: #0d0d0d;
    }

    .payment-guide-icon svg {
        width: 20px;
        height: 20px;
    }

    .payment-guide-title {
        margin: 0;
        color: var(--payment-text);
        font-size: 17px;
        line-height: 1.35;
        font-weight: 800;
    }

    .payment-guide-description {
        max-width: 760px;
        margin: 5px 0 0;
        color: var(--payment-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .payment-step-list {
        display: grid;
        gap: 12px;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: payment-step;
    }

    .payment-step {
        display: grid;
        grid-template-columns: 34px minmax(0, 1fr);
        gap: 12px;
        align-items: start;
        color: var(--payment-text-secondary);
        font-size: 15px;
        line-height: 1.7;
        counter-increment: payment-step;
    }

    .payment-step::before {
        content: counter(payment-step);
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border: 1px solid var(--payment-border);
        border-radius: 50%;
        background: #0c0c0c;
        color: var(--payment-gold);
        font-size: 13px;
        font-weight: 800;
    }

    .payment-step strong {
        color: var(--payment-text);
    }

    .payment-note {
        margin-top: 17px;
        padding: 14px 16px;
        border-left: 3px solid var(--payment-gold);
        border-radius: 0 10px 10px 0;
        background: rgba(226, 201, 151, .045);
        color: var(--payment-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .payment-note strong {
        color: var(--payment-text-secondary);
    }

    .payment-method-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .payment-method-options.qris-only {
        grid-template-columns: minmax(0, 1fr);
    }

    .payment-method-card {
        display: block;
        width: 100%;
        min-width: 0;
        text-align: left;
        font: inherit;
        color: inherit;
        cursor: pointer;
        transition: border-color var(--payment-transition), background var(--payment-transition), transform var(--payment-transition), box-shadow var(--payment-transition);
    }

    .payment-method-card:hover {
        border-color: var(--payment-gold);
        transform: translateY(-2px);
    }

    .payment-method-card.is-selected {
        border-color: var(--payment-gold);
        background: linear-gradient(145deg, rgba(226, 201, 151, .12), rgba(226, 201, 151, .04));
        box-shadow: inset 0 0 0 1px rgba(226, 201, 151, .08), 0 10px 30px rgba(0, 0, 0, .12);
    }

    .payment-method-card .payment-method-check {
        opacity: 0;
        transform: scale(.85);
        transition: opacity var(--payment-transition), transform var(--payment-transition);
    }

    .payment-method-card.is-selected .payment-method-check {
        opacity: 1;
        transform: scale(1);
    }

    .payment-method-icon,
    .payment-method-name,
    .payment-method-description {
        display: block;
    }

    .payment-method-icon svg,
    .payment-method-check svg {
        width: 100%;
        height: 100%;
    }

    .payment-step {
        display: flex;
        gap: 12px;
    }

    .payment-step::before {
        flex: 0 0 34px;
    }

    .payment-guide[hidden] {
        display: none !important;
    }

    .payment-submit-area {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid var(--payment-border-soft);
    }

    .payment-submit {
        width: 100%;
        min-height: 58px;
        padding: 14px 22px;
        border: 1px solid var(--payment-gold);
        border-radius: 15px;
        background: linear-gradient(
            135deg,
            var(--payment-gold),
            var(--payment-gold-hover)
        );
        color: #11100d;
        font: inherit;
        font-size: 16px;
        font-weight: 900;
        letter-spacing: .01em;
        cursor: pointer;
        transition:
            transform var(--payment-transition),
            box-shadow var(--payment-transition),
            background var(--payment-transition);
    }

    .payment-submit:hover,
    .payment-submit:focus-visible {
        background: linear-gradient(
            135deg,
            var(--payment-gold-hover),
            var(--payment-gold-dark)
        );
        transform: translateY(-2px);
        box-shadow: var(--payment-shadow-hover);
        outline: none;
    }

    .payment-submit:disabled {
        opacity: .68;
        cursor: wait;
        transform: none;
        box-shadow: none;
    }

    .payment-secure-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 13px;
        color: var(--payment-dim);
        font-size: 13px;
        line-height: 1.6;
        text-align: center;
    }

    .payment-summary {
        position: sticky;
        top: 104px;
    }

    .payment-summary-header {
        padding: 26px 26px 21px;
        border-bottom: 1px solid var(--payment-border-soft);
    }

    .payment-summary-title {
        margin: 0;
        color: var(--payment-text);
        font-family: "Playfair Display", Georgia, serif;
        font-size: 24px;
        line-height: 1.25;
        font-weight: 600;
    }

    .payment-summary-count {
        margin-top: 6px;
        color: var(--payment-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .payment-summary-body {
        padding: 23px 26px 26px;
    }

    .payment-item-list {
        display: grid;
        gap: 17px;
    }

    .payment-item {
        display: grid;
        min-width: 0;
        grid-template-columns: 72px minmax(0, 1fr);
        gap: 14px;
        align-items: center;
    }

    .payment-item-image {
        width: 72px;
        height: 72px;
        overflow: hidden;
        border: 1px solid var(--payment-border);
        border-radius: 14px;
        background: #0d0d0d;
    }

    .payment-item-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .payment-image-fallback {
        width: 100%;
        height: 100%;
        display: grid;
        place-items: center;
        color: #8b806f;
    }

    .payment-image-fallback svg {
        width: 20px;
        height: 20px;
    }

    .payment-item-name {
        min-width: 0;
        overflow-wrap: anywhere;
        color: var(--payment-text);
        font-size: 15px;
        line-height: 1.45;
        font-weight: 800;
    }

    .payment-item-meta {
        margin-top: 4px;
        color: var(--payment-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .payment-item-price {
        margin-top: 5px;
        color: var(--payment-gold);
        font-size: 14px;
        line-height: 1.45;
        font-weight: 800;
    }

    .payment-total {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--payment-border-soft);
    }

    .payment-total-label {
        color: var(--payment-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .payment-total-value {
        min-width: 0;
        overflow-wrap: anywhere;
        color: var(--payment-gold);
        font-size: 24px;
        line-height: 1.25;
        font-weight: 900;
        text-align: right;
    }

    .payment-back {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 52px;
        margin-top: 17px;
        padding: 0 16px;
        border: 1px solid var(--payment-border);
        border-radius: 14px;
        color: var(--payment-text-secondary);
        background: rgba(226, 201, 151, .025);
        text-decoration: none;
        font-size: 15px;
        font-weight: 800;
        transition:
            color var(--payment-transition),
            border-color var(--payment-transition),
            background var(--payment-transition),
            transform var(--payment-transition);
    }

    .payment-back:hover,
    .payment-back:focus-visible {
        color: var(--payment-gold);
        border-color: var(--payment-border-strong);
        background: rgba(226, 201, 151, .06);
        transform: translateY(-1px);
        outline: none;
    }

    .payment-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(0, 0, 0, .76);
        backdrop-filter: blur(9px);
        -webkit-backdrop-filter: blur(9px);
    }

    .payment-modal-overlay.active {
        display: flex;
    }

    .payment-modal {
        width: min(500px, 100%);
        max-height: min(90vh, 720px);
        overflow-y: auto;
        padding: 30px;
        border: 1px solid var(--payment-border-strong);
        border-radius: var(--payment-radius-lg);
        background:
            linear-gradient(
                145deg,
                rgba(255, 255, 255, .025),
                rgba(255, 255, 255, .01)
            ),
            var(--payment-card);
        box-shadow: var(--payment-shadow-hover);
    }

    .payment-modal-icon {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        margin-bottom: 18px;
        border: 1px solid rgba(226, 201, 151, .25);
        border-radius: 15px;
        color: var(--payment-gold);
        background: rgba(226, 201, 151, .06);
    }

    .payment-modal-icon svg {
        width: 24px;
        height: 24px;
    }

    .payment-modal-title {
        margin: 0;
        color: var(--payment-text);
        font-family: "Playfair Display", Georgia, serif;
        font-size: 30px;
        font-weight: 600;
        line-height: 1.2;
    }

    .payment-modal-text {
        margin: 10px 0 0;
        color: var(--payment-muted);
        font-size: 15px;
        line-height: 1.75;
    }

    .payment-modal-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 25px;
    }

    .payment-modal-button {
        min-height: 52px;
        padding: 12px 18px;
        border-radius: 14px;
        font: inherit;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        transition: all var(--payment-transition);
    }

    .payment-modal-cancel {
        border: 1px solid var(--payment-border);
        color: var(--payment-text-secondary);
        background: #181818;
    }

    .payment-modal-cancel:hover,
    .payment-modal-cancel:focus-visible {
        color: var(--payment-text);
        border-color: var(--payment-border-strong);
        background: #202020;
        outline: none;
    }

    .payment-modal-confirm {
        border: 1px solid var(--payment-gold);
        color: #11100d;
        background: linear-gradient(
            135deg,
            var(--payment-gold),
            var(--payment-gold-hover)
        );
    }

    .payment-modal-confirm:hover,
    .payment-modal-confirm:focus-visible {
        background: linear-gradient(
            135deg,
            var(--payment-gold-hover),
            var(--payment-gold-dark)
        );
        transform: translateY(-1px);
        outline: none;
    }

    .payment-page a:focus-visible,
    .payment-page button:focus-visible,
    .payment-page input:focus-visible,
    .payment-modal-overlay button:focus-visible {
        outline: 3px solid rgba(226, 201, 151, .45);
        outline-offset: 3px;
    }

    @media (min-width: 1500px) {
        .payment-container {
            width: min(1360px, calc(100% - 96px));
        }

        .payment-grid {
            gap: 30px;
        }
    }

    @media (max-width: 1200px) {
        .payment-container {
            width: min(1120px, calc(100% - 56px));
        }

        .payment-grid {
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 22px;
        }

        .payment-title {
            font-size: clamp(45px, 6vw, 66px);
        }
    }

    @media (max-width: 1000px) {
        .payment-page {
            padding-top: 104px;
        }

        .payment-container {
            width: min(900px, calc(100% - 44px));
        }

        .payment-grid {
            grid-template-columns: 1fr;
        }

        .payment-summary {
            position: static;
        }

        .payment-summary-header,
        .payment-summary-body {
            padding-left: 28px;
            padding-right: 28px;
        }
    }

    @media (max-width: 768px) {
        .payment-page {
            padding: 96px 0 68px;
        }

        .payment-container {
            width: calc(100% - 32px);
        }

        .payment-heading {
            margin-bottom: 26px;
        }

        .payment-title {
            font-size: clamp(38px, 12vw, 50px);
        }

        .payment-description {
            font-size: 15px;
            line-height: 1.75;
        }

        .payment-panel {
            border-radius: 22px;
        }

        .payment-panel-header,
        .payment-panel-body {
            padding: 20px;
        }

        .payment-panel-title,
        .payment-summary-title {
            font-size: 21px;
        }

        .payment-panel-subtitle {
            font-size: 14px;
        }

        .payment-form-group {
            margin-bottom: 21px;
        }

        .payment-label {
            font-size: 15px;
        }

        .payment-input {
            min-height: 56px;
            padding: 0 15px;
            font-size: 16px;
            border-radius: 13px;
        }

        .payment-hint,
        .payment-error {
            font-size: 13px;
        }

        .payment-method-heading {
            font-size: 15px;
        }

        .payment-method-card {
            padding: 18px;
            min-height: 115px;
            border-radius: 14px;
        }

        .payment-method-name {
            font-size: 16px;
        }

        .payment-method-description {
            font-size: 13px;
        }

        .payment-guide {
            padding: 18px;
            border-radius: 14px;
        }

        .payment-guide-title {
            font-size: 16px;
        }

        .payment-guide-description {
            font-size: 13px;
        }

        .payment-step {
            grid-template-columns: 32px minmax(0, 1fr);
            gap: 10px;
            font-size: 14px;
        }

        .payment-step::before {
            width: 32px;
            height: 32px;
            font-size: 12px;
        }

        .payment-note {
            font-size: 13px;
        }

    .payment-submit-area {
            margin-top: 24px;
            padding-top: 20px;
        }

        .payment-submit {
            min-height: 58px;
            border-radius: 13px;
            font-size: 16px;
        }

        .payment-secure-note {
            align-items: flex-start;
            font-size: 12px;
            line-height: 1.55;
        }

        .payment-summary-header {
            padding: 20px 20px 18px;
        }

        .payment-summary-body {
            padding: 20px;
        }

        .payment-summary-count {
            font-size: 13px;
        }

        .payment-item {
            grid-template-columns: 64px minmax(0, 1fr);
            gap: 12px;
        }

        .payment-item-image {
            width: 64px;
            height: 64px;
            border-radius: 12px;
        }

        .payment-item-name {
            font-size: 14px;
        }

        .payment-item-meta,
        .payment-item-price {
            font-size: 13px;
        }

        .payment-total {
            align-items: flex-start;
            flex-direction: column;
            gap: 5px;
        }

        .payment-total-value {
            font-size: 23px;
            text-align: left;
        }

        .payment-back {
            min-height: 52px;
            font-size: 14px;
        }

        .payment-modal-overlay {
            padding: 14px;
        }

        .payment-modal {
            padding: 24px 20px;
            border-radius: 22px;
        }

        .payment-modal-title {
            font-size: 27px;
        }

        .payment-modal-text {
            font-size: 14px;
        }
    }

    @media (max-width: 420px) {
        .payment-method-options {
            grid-template-columns: 1fr;
        }

        .payment-method-card {
            min-height: 104px;
        }

        .payment-container {
            width: calc(100% - 20px);
        }

        .payment-page {
            padding-top: 88px;
        }

        .payment-title {
            font-size: clamp(36px, 12vw, 46px);
        }

        .payment-panel-header,
        .payment-panel-body {
            padding: 18px;
        }

        .payment-input {
            min-height: 54px;
            font-size: 16px;
        }

        .payment-method-card {
            padding: 17px;
        }

        .payment-guide {
            padding: 16px;
        }

        .payment-item {
            grid-template-columns: 58px minmax(0, 1fr);
        }

        .payment-item-image {
            width: 58px;
            height: 58px;
        }

        .payment-modal-actions {
            grid-template-columns: 1fr;
        }

        .payment-modal-button {
            width: 100%;
        }
    }

    @media (max-width: 360px) {
        .payment-container {
            width: calc(100% - 16px);
        }

        .payment-page {
            padding-top: 84px;
        }

        .payment-title {
            font-size: 34px;
        }

        .payment-description {
            font-size: 14px;
        }

        .payment-panel-header,
        .payment-panel-body {
            padding: 16px;
        }

        .payment-input {
            padding: 0 14px;
        }

        .payment-item {
            grid-template-columns: 54px minmax(0, 1fr);
            gap: 10px;
        }

        .payment-item-image {
            width: 54px;
            height: 54px;
        }

        .payment-item-name {
            font-size: 13px;
        }

        .payment-item-meta,
        .payment-item-price {
            font-size: 12px;
        }
    }

    .payment-page button,
    .payment-page a,
    .payment-page input {
        -webkit-tap-highlight-color: transparent;
    }

    .payment-page p,
    .payment-page li,
    .payment-page label,
    .payment-page input,
    .payment-page button {
        overflow-wrap: anywhere;
    }

    .payment-page button,
    .payment-page a {
        touch-action: manipulation;
    }

    @media (min-width: 1600px) {
        .payment-container {
            width: min(1400px, calc(100% - 120px));
        }

        .payment-description,
        .payment-panel-subtitle,
        .payment-guide-description {
            font-size: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .payment-page *,
        .payment-page *::before,
        .payment-page *::after,
        .payment-modal-overlay *,
        .payment-modal-overlay *::before,
        .payment-modal-overlay *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }

    .payment-page .payment-input select { color-scheme: dark; }
    .payment-page select.payment-input { color-scheme: dark; }
    .payment-page textarea.payment-input { padding: 15px 17px; min-height: 100px; resize: vertical; }
    .payment-page .outing-fields { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 18px; }
    .payment-page .payment-option { display:flex; align-items:center; gap:12px; padding:16px; margin-bottom:10px; border:1px solid var(--payment-border); border-radius:14px; cursor:pointer; }
    .payment-page .payment-option:has(input:checked) { border-color:var(--payment-gold); background:rgba(226,201,151,.06); }
    .payment-page .payment-option input { accent-color:var(--payment-gold); flex-shrink:0; }
    .payment-page .payment-option strong { display:block; color:var(--payment-text); font-size:16px; }
    .payment-page .payment-option small { color:var(--payment-muted); font-size:14px; line-height:1.6; }
    .payment-page .total-row { display:flex; justify-content:space-between; gap:12px; margin-top:14px; color:var(--payment-text-secondary); }
    .payment-page .field-error { color:var(--payment-danger); font-size:14px; }
    @media(max-width:600px) { .payment-page .outing-fields { grid-template-columns:1fr; } }
    .outing-page-heading {
        width: 100%;
        text-align: center;
        margin: 0 auto 32px;
    }

    .outing-page-heading h1 {
        font-family: "Playfair Display", Georgia, serif;
        font-size: clamp(28px, 3.5vw, 44px);
        font-weight: 600;
        line-height: 1.2;
        color: #f8f4ed;
        margin: 0 0 12px;
        text-align: center;
    }

    .outing-page-heading p {
        max-width: 700px;
        margin: 0 auto;
        font-size: 15px;
        line-height: 1.7;
        color: #a89988;
        text-align: center;
    }

    @media (max-width: 640px) {
        .outing-page-heading {
            margin-bottom: 24px;
        }

        .outing-page-heading h1 {
            font-size: 28px;
        }

        .outing-page-heading p {
            font-size: 13px;
        }
    }

    .payment-page .payment-heading {
        text-align: center;
        margin-bottom: 32px;
    }

    .payment-page .payment-title {
        font-size: clamp(28px, 3.5vw, 44px);
        line-height: 1.2;
    }

    .payment-page .payment-description {
        max-width: 700px;
        margin: 12px auto 0;
        text-align: center;
        font-size: 15px;
    }
</style>
<div class="payment-page">
 <div class="payment-container">
  <div class="payment-heading">
    <div class="outing-page-heading">
        <h1>Reservasi Paket Outing</h1>
        <p>
            Lengkapi informasi rombongan sekolah untuk
            mengajukan reservasi kunjungan.
        </p>
    </div>
  </div>
  <div class="payment-grid">
   <div class="payment-panel">
    <div class="payment-panel-header">
     <h2 class="payment-panel-title">Data Reservasi</h2>
     <p class="payment-panel-subtitle">Gunakan nomor WhatsApp yang aktif untuk koordinasi kunjungan.</p>
    </div>
    <div class="payment-panel-body">
        @if ($errors->any())
            <div style="
                padding:15px;
                margin-bottom:20px;
                border:1px solid #854747;
                background:#291818;
                color:#e39797;
                border-radius:10px;
                font-size:13px;
            ">
                <strong>Mohon periksa kembali data reservasi.</strong>

                <ul style="margin-bottom:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        @if (session('error'))

            <div style="
                padding:15px;
                margin-bottom:20px;
                background:#291818;
                color:#e39797;
                border-radius:10px;
            ">
                {{ session('error') }}
            </div>

        @endif

        <form
            id="formReservasi"
            method="POST"
            action="{{ route('public.paketbundling.reservasi.store', $paketBundling->id_paket_bundling) }}"
        >

            @csrf

            <div class="payment-form-group">

                <label class="payment-label" for="nama_sekolah">
                    Nama Sekolah
                    <span class="required">*</span>
                </label>

                <input class="payment-input" type="text"
                       id="nama_sekolah"
                       name="nama_sekolah"
                       value="{{ old('nama_sekolah') }}"
                       maxlength="255"
                       placeholder="Contoh: SD Negeri 1 Blora"
                       required>

            </div>

            <div class="payment-form-group">

                <label class="payment-label" for="jenjang_sekolah">
                    Jenjang Sekolah
                    <span class="required">*</span>
                </label>

                <select class="payment-input" id="jenjang_sekolah"
                        name="jenjang_sekolah"
                        required>

                    <option value="">
                        Pilih jenjang sekolah
                    </option>

                    @foreach(['TK', 'SD', 'SMP'] as $jenjang)

                        <option value="{{ $jenjang }}"
                            @selected(old('jenjang_sekolah') === $jenjang)>

                            {{ $jenjang }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="payment-form-group">

                <label class="payment-label" for="nama_pelanggan">
                    Nama Guru / Penanggung Jawab
                    <span class="required">*</span>
                </label>

                <input class="payment-input" type="text"
                       id="nama_pelanggan"
                       name="nama_pelanggan"
                       maxlength="255"
                       value="{{ old('nama_pelanggan') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

            </div>

            @include('public.components.whatsapp-input', [
                'waFormat' => 'local'
            ])

            @include('public.components.visit-calendar', [
                'minimumDate' => $tanggalMinimal,
                'calendarHint' => 'Reservasi Paket Outing dilakukan minimal H-7 sebelum kunjungan.'
            ])

            <div class="payment-form-group">

                <label class="payment-label" for="jumlah_peserta_rencana">
                    Jumlah Peserta
                    <span class="required">*</span>
                </label>

                <input class="payment-input" type="number"
                    id="jumlah_peserta_rencana"
                    name="jumlah_peserta_rencana"
                    min="1"
                    max="40"
                    step="1"
                    value="{{ old('jumlah_peserta_rencana') }}"
                    placeholder="Masukkan jumlah peserta"
                    required>

                <small class="payment-hint">
                    Maksimal 40 orang dalam satu rombongan.
                </small>

                @error('jumlah_peserta_rencana')
                    <div class="field-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="payment-form-group"
                 style="margin-top:24px;">

                <label class="payment-label">
                    Skema Pembayaran
                    <span class="required">*</span>
                </label>

                <label class="payment-option">

                    <input type="radio"
                           name="skema_pembayaran"
                           value="Tanpa DP"
                           @checked(old('skema_pembayaran', 'Tanpa DP') === 'Tanpa DP')
                           required>

                    <div>
                        <strong>Tanpa DP</strong>
                        <small>
                            Reservasi tanpa uang muka (DP). Pembayaran dilakukan setelah kegiatan.
                        </small>
                    </div>

                </label>

                <label class="payment-option">

                    <input type="radio"
                           name="skema_pembayaran"
                           value="DP"
                           @checked(old('skema_pembayaran') === 'DP')>

                    <div>
                        <strong>Pembayaran DP</strong>
                        <small>
                            Bayar DP {{ (int) config('outing.dp_percentage', 50) }}% sekarang melalui QRIS.
                            Sisa Pembayaran dilakukan setelah kegiatan.
                        </small>
                    </div>

                </label>

                <label class="payment-option">

                    <input type="radio"
                           name="skema_pembayaran"
                           value="Lunas"
                           @checked(old('skema_pembayaran') === 'Lunas')>

                    <div>
                        <strong>Pembayaran Lunas</strong>
                        <small>
                            Bayar seluruh tagihan sekarang melalui QRIS.
                        </small>
                    </div>

                </label>

            </div>

            <div class="payment-form-group">

                <label class="payment-label" for="catatan_pelanggan">
                    Catatan Tambahan (Opsional)
                </label>

                <textarea class="payment-input" id="catatan_pelanggan"
                          name="catatan_pelanggan"
                          maxlength="1000"
                          placeholder="Informasi tambahan mengenai kunjungan...">{{ old('catatan_pelanggan') }}</textarea>

            </div>

            <div class="payment-submit-area">
                <button type="submit" class="payment-submit">Ajukan Reservasi</button>
                <p class="payment-secure-note">Setelah reservasi berhasil, konfirmasi detail reservasi kepada Admin melalui WhatsApp.</p>
            </div>
        </form>
    </div>
   </div>
   <aside class="payment-panel payment-summary">
    <div class="payment-summary-header"><h2 class="payment-summary-title">Ringkasan Reservasi</h2></div>
    <div class="payment-summary-body">
        <div class="payment-guide">

            <h2 class="payment-panel-title">{{ $paketBundling->nama_paket }}</h2>

            <div class="payment-total-value">
                Rp {{ number_format($paketBundling->harga, 0, ',', '.') }}
            </div>

            <small>Harga per rombongan</small>

            <div style="
                margin-top:16px;
                padding-top:14px;
                border-top:1px solid rgba(226,201,151,.15);
                display:flex;
                flex-direction:column;
                gap:8px;
                color:#e2c997;
                font-size:13px;
                line-height:1.6;
            ">

                @if($paketBundling->wahanas->contains('kategori', 'HTM'))
                    <span>
                        &#10003; Sudah termasuk tiket masuk (HTM)
                    </span>
                @endif

                <span>
                    &#10003; Sudah termasuk guide / pemandu
                </span>

                <span>
                    &#10003; Maksimal 40 peserta per rombongan
                </span>

            </div>

        </div>


     <div class="total-row"><span>Bayar Sekarang</span><strong id="nominalBayar">Rp 0</strong></div>
     <div class="total-row"><span>Sisa Pembayaran</span><strong id="sisaBayar">Rp {{ number_format($paketBundling->harga, 0, ',', '.') }}</strong></div>
     <div class="payment-total"><span class="payment-total-label">Total Tagihan</span><strong class="payment-total-value">Rp {{ number_format($paketBundling->harga, 0, ',', '.') }}</strong></div>
     <a class="payment-back" href="{{ route('public.paketbundling.show', $paketBundling->id_paket_bundling) }}">&larr; Kembali ke Detail Paket</a>
    </div>
   </aside>
  </div>
 </div>
</div>
<script>
(function () {
    const formReservasi = document.getElementById('formReservasi');

    const hargaPaket = @json((int) $paketBundling->harga);

    const persentaseDp = @json(
        (int) config('outing.dp_percentage', 50)
    );

    const pilihanPembayaran = document.querySelectorAll(
        'input[name="skema_pembayaran"]'
    );

    function formatRupiah(nominal) {
        return 'Rp ' + nominal.toLocaleString('id-ID');
    }

    function hitungPembayaranOuting() {

        const skema = document.querySelector(
            'input[name="skema_pembayaran"]:checked'
        )?.value;

        let bayar = 0;

        if (skema === 'DP') {
            bayar = Math.ceil(
                hargaPaket * persentaseDp / 100
            );
        }

        if (skema === 'Lunas') {
            bayar = hargaPaket;
        }

        document.getElementById('nominalBayar')
            .textContent = formatRupiah(bayar);

        document.getElementById('sisaBayar')
            .textContent = formatRupiah(hargaPaket - bayar);

        const tombol = formReservasi.querySelector(
            'button[type="submit"]'
        );

        tombol.textContent = skema === 'Tanpa DP'
            ? 'Reservasi Sekarang'
            : 'Lanjut Pembayaran QRIS';
    }

    pilihanPembayaran.forEach(function (input) {
        input.addEventListener(
            'change',
            hitungPembayaranOuting
        );
    });

    hitungPembayaranOuting();


    formReservasi.addEventListener('submit', function () {

        const submitButton =
            this.querySelector('button[type="submit"]');

        if (submitButton) {

            submitButton.disabled = true;

            submitButton.textContent =
                'Mengirim Reservasi...';

            submitButton.style.opacity = '0.7';

            submitButton.style.cursor = 'wait';

        }

    });

})();
</script>
@endsection
