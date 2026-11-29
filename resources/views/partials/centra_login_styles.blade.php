<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after {
    box-sizing: border-box;
}
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #FFFFFF;
    color: #0F172A;
    -webkit-font-smoothing: antialiased;
    text-rendering: optimizeLegibility;
    overflow-x: hidden;
}
.ce-login-shell {
    display: flex;
    min-height: 100vh;
    width: 100%;
    background: #FFFFFF;
}
/* Left Hero Photography Panel */
.ce-login-hero {
    position: relative;
    flex: 1.25;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 40px 48px 44px;
    background-color: #0F172A;
    color: #FFFFFF;
}
.ce-login-hero__img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    opacity: 1;
}
.ce-login-hero__scrim {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        rgba(15, 23, 42, 0.42) 0%,
        rgba(15, 23, 42, 0.00) 24%,
        rgba(15, 23, 42, 0.00) 56%,
        rgba(15, 23, 42, 0.56) 78%,
        rgba(15, 23, 42, 0.88) 100%
    );
    pointer-events: none;
}
.ce-login-hero__top {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ce-login-hero__logo {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}
.ce-login-hero__logo img {
    height: 44px;
    width: auto;
    display: block;
    filter: drop-shadow(0 2px 10px rgba(15, 23, 42, 0.35));
}
.ce-login-hero__home-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.42);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.20);
    color: #F8FAFC;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s ease, border-color 0.2s ease;
}
.ce-login-hero__home-link:hover,
.ce-login-hero__home-link:focus-visible {
    background: rgba(15, 23, 42, 0.68);
    border-color: rgba(255, 255, 255, 0.45);
    color: #FFFFFF;
    text-decoration: none;
    outline: 2px solid #38BDF8;
    outline-offset: 2px;
}
.ce-login-hero__content {
    position: relative;
    z-index: 2;
    max-width: 560px;
}
.ce-login-hero__badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 8px;
    background: rgba(15, 23, 42, 0.52);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #F1F5F9;
    font-size: 12.5px;
    font-weight: 500;
    letter-spacing: 0.01em;
    margin-bottom: 16px;
}
.ce-login-hero__badge-dot {
    display: none;
}
.ce-login-hero__title {
    margin: 0 0 12px;
    font-size: clamp(26px, 2.5vw, 34px);
    font-weight: 700;
    line-height: 1.28;
    letter-spacing: -0.012em;
    color: #FFFFFF;
    text-shadow: 0 2px 14px rgba(15, 23, 42, 0.42);
}
.ce-login-hero__desc {
    margin: 0 0 22px;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.65;
    color: rgba(241, 245, 249, 0.90);
    max-width: 500px;
}
.ce-login-hero__features {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 18px;
    padding-top: 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.16);
}
.ce-login-hero__feature {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
    color: rgba(248, 250, 252, 0.92);
}
.ce-login-hero__feature svg {
    width: 16px;
    height: 16px;
    color: #38BDF8;
    flex-shrink: 0;
}

/* Right Form Panel */
.ce-login-panel {
    width: 44%;
    min-width: 440px;
    max-width: 560px;
    min-height: 100vh;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 36px 48px;
    overflow-y: auto;
    position: relative;
}
.ce-login-box {
    width: 100%;
    max-width: 396px;
}
.ce-login-mobile-logo {
    display: none;
    text-align: center;
    margin-bottom: 24px;
}
.ce-login-mobile-logo img {
    height: 42px;
    width: auto;
}
/* Role Switcher Segmented Tabs */
.ce-role-tabs {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 4px;
    padding: 4px;
    background: #F1F5F9;
    border-radius: 12px;
    margin-bottom: 28px;
    border: 1px solid #E2E8F0;
}
.ce-role-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 10px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.18s ease;
    white-space: nowrap;
}
.ce-role-tab:hover {
    color: #0F172A;
    text-decoration: none;
}
.ce-role-tab:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}
.ce-role-tab.is-active {
    background: #FFFFFF;
    color: #1E3A8A;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08), 0 1px 2px rgba(15, 23, 42, 0.05);
}
.ce-role-tab svg {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
}
.ce-login-header {
    margin-bottom: 24px;
}
.ce-login-header h2 {
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.015em;
    color: #0F172A;
    line-height: 1.3;
}
.ce-login-header p {
    margin: 0;
    font-size: 13.5px;
    font-weight: 400;
    color: #475569;
    line-height: 1.55;
}
.ce-alert {
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 18px;
    font-weight: 500;
}
.ce-alert--error {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #B91C1C;
}
.ce-alert--success {
    background: #ECFDF5;
    border: 1px solid #A7F3D0;
    color: #047857;
}
.ce-field {
    margin-bottom: 18px;
}
.ce-field__label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 7px;
}
.ce-field__label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin: 0;
    text-transform: none;
    letter-spacing: 0;
}
.ce-field__forgot {
    font-size: 12.5px;
    font-weight: 600;
    color: #2563EB;
    text-decoration: none;
}
.ce-field__forgot:hover,
.ce-field__forgot:focus-visible {
    color: #1D4ED8;
    text-decoration: underline;
    outline: none;
}
.ce-input {
    width: 100%;
    height: 46px;
    padding: 0 14px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #0F172A;
    background: #F8FAFC;
    font-family: inherit;
    transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
}
.ce-input::placeholder {
    color: #94A3B8;
    font-weight: 400;
}
.ce-input:hover {
    border-color: #94A3B8;
    background: #FFFFFF;
}
.ce-input:focus {
    background: #FFFFFF;
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    outline: 2px solid transparent;
}
.ce-input:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 1px;
}
.ce-input:is(:autofill, :-webkit-autofill),
.auth-password-field input:is(:autofill, :-webkit-autofill) {
    border-color: #2563EB;
    box-shadow: inset 0 0 0 2px rgba(37, 99, 235, 0.25), inset 0 0 0 100vmax #EFF6FF;
    -webkit-text-fill-color: #0F172A;
    caret-color: #0F172A;
}
.ce-input:is(:autofill, :-webkit-autofill):focus-visible,
.auth-password-field input:is(:autofill, :-webkit-autofill):focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
    box-shadow: inset 0 0 0 2px rgba(37, 99, 235, 0.35), inset 0 0 0 100vmax #FFFFFF, 0 0 0 4px rgba(37, 99, 235, 0.12);
}
/* Override x-password-input cleanly inside Centra login */
.ce-login-box .auth-password-field input {
    height: 46px;
    padding: 0 44px 0 14px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #0F172A;
    background: #F8FAFC;
    font-family: inherit;
    transition: border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
}
.ce-login-box .auth-password-field input:hover {
    border-color: #94A3B8;
    background: #FFFFFF;
}
.ce-login-box .auth-password-field input:focus {
    background: #FFFFFF;
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
}
.ce-btn-primary {
    width: 100%;
    height: 46px;
    margin-top: 6px;
    border: none;
    border-radius: 10px;
    background: #1E3A8A;
    color: #FFFFFF;
    font-family: inherit;
    font-size: 14.5px;
    font-weight: 600;
    letter-spacing: 0;
    text-transform: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(30, 58, 138, 0.22);
    transition: background-color 0.16s ease, box-shadow 0.16s ease, transform 0.12s ease;
}
.ce-btn-primary:hover {
    background: #1D4ED8;
    box-shadow: 0 6px 16px -4px rgba(29, 78, 216, 0.35);
    transform: translateY(-1px);
}
.ce-btn-primary:active {
    transform: translateY(0);
}
.ce-btn-primary:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}
.ce-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 22px 0 18px;
    color: #94A3B8;
    font-size: 12px;
    font-weight: 500;
}
.ce-divider::before,
.ce-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #E2E8F0;
}
.ce-oauth-btn {
    width: 100%;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.16s ease, border-color 0.16s ease, color 0.16s ease;
}
.ce-oauth-btn:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
    color: #0F172A;
    text-decoration: none;
}
.ce-oauth-btn:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}
/* Local Demo Quick Fill */
.ce-quick-demo {
    margin-top: 20px;
    padding: 12px 14px;
    border-radius: 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
}
.ce-quick-demo__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}
.ce-quick-demo__title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #64748B;
}
.ce-quick-demo__tag {
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 999px;
    background: #DBEAFE;
    color: #1D4ED8;
}
.ce-quick-demo__btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 8px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #1E293B;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    text-transform: none;
    letter-spacing: 0;
    cursor: pointer;
    transition: border-color 0.16s ease, background 0.16s ease;
}
.ce-quick-demo__btn:hover {
    border-color: #2563EB;
    background: #EFF6FF;
    color: #1E3A8A;
}
.ce-quick-demo__btn:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 2px;
}
.ce-quick-demo__email {
    font-size: 12px;
    font-weight: 500;
    color: #64748B;
}
.ce-login-footer {
    margin-top: 28px;
    text-align: center;
    font-size: 12.5px;
    color: #94A3B8;
}
.ce-login-footer a {
    color: #475569;
    font-weight: 600;
    text-decoration: none;
}
.ce-login-footer a:hover {
    color: #2563EB;
}

@media (max-width: 960px) {
    .ce-login-hero {
        display: none !important;
    }
    .ce-login-panel {
        width: 100%;
        min-width: 0;
        max-width: none;
        padding: 32px 20px;
        background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 40%);
    }
    .ce-login-mobile-logo {
        display: block;
    }
}
</style>
