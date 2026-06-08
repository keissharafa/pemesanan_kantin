<style>
  @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html {
    min-height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 16px;
    background: #F0F0FA;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }

  body {
    width: 100%;
    max-width: 420px;
    background: #fff;
    border-radius: 20px;
    padding: 44px 40px 40px;
    box-shadow: 0 4px 30px rgba(100,100,160,0.10);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0;
  }

  /* Icon lingkaran oranye muda */
  .brand-icon {
    width: 68px;
    height: 68px;
    background: #FFF3E0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
  }
  .brand-icon svg {
    width: 32px;
    height: 32px;
    color: #F59E0B;
  }

  h1 {
    font-size: 26px;
    font-weight: 800;
    color: #1a1a2e;
    text-align: center;
    margin-bottom: 4px;
    letter-spacing: -0.5px;
  }

  .subtitle {
    font-size: 14px;
    color: #9CA3AF;
    text-align: center;
    margin-bottom: 32px;
    font-weight: 400;
  }

  /* Error message */
  .error-msg {
    font-size: 13px;
    color: #D92D20;
    background: #FEF3F2;
    border: 1px solid #FECDCA;
    border-radius: 8px;
    padding: 10px 14px;
    text-align: center;
    width: 100%;
    margin-bottom: 16px;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100%;
  }

  .field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .field-label-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  label {
    font-size: 13.5px;
    font-weight: 600;
    color: #374151;
  }

  .forgot-link {
    font-size: 13px;
    font-weight: 600;
    color: #F59E0B;
    text-decoration: none;
    cursor: default;
    pointer-events: none;
  }

  .input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
  }

  .input-icon {
    position: absolute;
    left: 14px;
    color: #9CA3AF;
    width: 17px;
    height: 17px;
    flex-shrink: 0;
  }

  input[type="text"],
  input[type="password"] {
    width: 100%;
    padding: 12px 14px 12px 40px;
    border: 1px solid #E5E7EB;
    border-radius: 10px;
    font-size: 14px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1a1a2e;
    background: #fff;
    outline: none;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  input[type="text"]::placeholder,
  input[type="password"]::placeholder { color: #C4C9D4; }
  input[type="text"]:focus,
  input[type="password"]:focus {
    border-color: #F59E0B;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.12);
  }

  br { display: none; }

  button[type="submit"] {
    width: 100%;
    padding: 13px;
    background: #F59E0B;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
    letter-spacing: 0.2px;
    transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
    box-shadow: 0 2px 10px rgba(245,158,11,0.30);
    margin-top: 4px;
  }
  button[type="submit"]:hover {
    background: #E08D00;
    box-shadow: 0 4px 18px rgba(245,158,11,0.40);
  }
  button[type="submit"]:active { transform: scale(0.98); }

  .footer-note {
    margin-top: 20px;
    font-size: 12px;
    color: #B0B7C3;
    text-align: center;
  }
</style>

<div class="brand-icon">
  <svg viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
    <path d="M3 9l1-5h16l1 5H3z" opacity=".3"/>
    <path d="M2 9h20v2a4 4 0 01-4 4H6a4 4 0 01-4-4V9z"/>
    <rect x="8" y="15" width="8" height="5" rx="1"/>
    <rect x="3" y="19" width="18" height="2" rx="1"/>
  </svg>
</div>

<h1>CanteenHub</h1>
<p class="subtitle">Vendor Portal</p>

@if(session('error'))
<div class="error-msg">{{ session('error') }}</div>
@endif

<form method="POST">
    @csrf

    <div class="field-group">
      <label for="username">Username</label>
      <div class="input-wrapper">
        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
        <input type="text" id="username" name="username" placeholder="Enter your username">
      </div>
    </div>

    <div class="field-group">
      <div class="field-label-row">
        <label for="password">Password</label>
        <a href="#" class="forgot-link">Forgot Password?</a>
      </div>
      <div class="input-wrapper">
        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
        </svg>
        <input type="password" id="password" name="password" placeholder="••••••••">
      </div>
    </div>

    <button type="submit">Login</button>
</form>