@extends('layouts.admin')
@section('title', 'Mail settings')

@section('content')
<div class="row g-3">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="mb-1">SMTP settings</h5>
                <p class="small text-secondary mb-4">Used for all e-mails (e.g. Contact Us inquiries). When saved here, these settings replace the <code>MAIL_*</code> values in <code>.env</code>.</p>

                <form method="POST" action="{{ route('admin.mail-settings.update') }}" autocomplete="off">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="host" class="form-label">SMTP host</label>
                            <input id="host" name="host" class="form-control" required placeholder="smtp.gmail.com" value="{{ old('host', $setting->host ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="port" class="form-label">Port</label>
                            <input id="port" name="port" type="number" class="form-control" required placeholder="587" value="{{ old('port', $setting->port ?? 587) }}">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input id="username" name="username" class="form-control" autocomplete="off" value="{{ old('username', $setting->username ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password"
                                   placeholder="{{ $setting && $setting->getDecryptedPassword() ? '•••••••• (saved)' : '' }}">
                            <div class="form-text">Leave empty to keep the saved password. Gmail: use an App Password.</div>
                        </div>
                    </div>
                    @php $enc = old('encryption', $setting->encryption ?? 'tls'); @endphp
                    <div class="mb-3" style="max-width:240px">
                        <label for="encryption" class="form-label">Encryption</label>
                        <select id="encryption" name="encryption" class="form-select">
                            <option value="tls" {{ $enc === 'tls' ? 'selected' : '' }}>TLS (port 587)</option>
                            <option value="ssl" {{ $enc === 'ssl' ? 'selected' : '' }}>SSL (port 465)</option>
                            <option value="" {{ $enc === '' || $enc === null ? 'selected' : '' }}>None</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="from_address" class="form-label">From e-mail</label>
                            <input id="from_address" name="from_address" type="email" class="form-control" required value="{{ old('from_address', $setting->from_address ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="from_name" class="form-label">From name</label>
                            <input id="from_name" name="from_name" class="form-control" placeholder="Avenir International School" value="{{ old('from_name', $setting->from_name ?? '') }}">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-2">Save settings</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card mb-3">
            <div class="card-body p-4">
                <h5 class="mb-1">Send test mail</h5>
                <p class="small text-secondary">Save the settings first, then send a test to check they work.</p>
                <form method="POST" action="{{ route('admin.mail-settings.test') }}">
                    @csrf
                    <label for="test_email" class="form-label">Send to</label>
                    <div class="input-group">
                        <input id="test_email" name="test_email" type="email" class="form-control" required value="{{ old('test_email', auth()->user()->email) }}">
                        <button class="btn btn-outline-primary"><i class="bi bi-send me-1"></i> Send</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-4 small">
                <div class="mb-2"><strong>Mail now used:</strong> {{ config('mail.default') }}{{ config('mail.default') === 'smtp' ? ' (' . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port') . ')' : '' }}</div>
                <div><strong>Contact Us inquiries go to:</strong> {{ config('mail.contact_us') ?: 'not set' }} <span class="text-secondary">(<code>CONTACT_US_MAIL</code> in .env)</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
