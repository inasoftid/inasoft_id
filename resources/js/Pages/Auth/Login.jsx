import { Head, useForm, Link, usePage } from '@inertiajs/react';

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({
        username: '',
        password: ''
    });

    const { flash } = usePage().props;

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/login');
    };

    return (
        <>
            <Head title="Admin Login - Inasoft.id" />

            <div className="login-container">
                <div className="login-box">
                    {/* Header */}
                    <div className="login-header">
                        <i className="fas fa-shield-alt"></i>
                        <h1>Admin Panel</h1>
                        <p>Inasoft.id Management</p>
                    </div>

                    {/* Body */}
                    <div className="login-body">
                        {/* Success Alert */}
                        {flash?.success && (
                            <div className="alert alert-success">
                                <i className="fas fa-check-circle"></i>
                                <span>{flash.success}</span>
                            </div>
                        )}

                        {/* Error Alert */}
                        {flash?.error && (
                            <div className="alert alert-error">
                                <i className="fas fa-exclamation-circle"></i>
                                <span>{flash.error}</span>
                            </div>
                        )}

                        {/* Login Form */}
                        <form onSubmit={handleSubmit}>
                            <div className="form-group">
                                <label htmlFor="username">
                                    <i className="fas fa-user"></i> Username
                                </label>
                                <div className="input-wrapper">
                                    <i className="fas fa-user"></i>
                                    <input
                                        type="text"
                                        id="username"
                                        name="username"
                                        placeholder="Masukkan username"
                                        value={data.username}
                                        onChange={(e) => setData('username', e.target.value)}
                                        required
                                        autoFocus
                                    />
                                </div>
                                {errors.username && (
                                    <span style={{color: '#dc3545', fontSize: '12px', marginTop: '5px', display: 'block'}}>
                                        {errors.username}
                                    </span>
                                )}
                            </div>

                            <div className="form-group">
                                <label htmlFor="password">
                                    <i className="fas fa-lock"></i> Password
                                </label>
                                <div className="input-wrapper">
                                    <i className="fas fa-lock"></i>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan password"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        required
                                    />
                                </div>
                                {errors.password && (
                                    <span style={{color: '#dc3545', fontSize: '12px', marginTop: '5px', display: 'block'}}>
                                        {errors.password}
                                    </span>
                                )}
                            </div>

                            <button type="submit" className="btn-login" disabled={processing}>
                                <i className="fas fa-sign-in-alt"></i> {processing ? 'Loading...' : 'Login'}
                            </button>

                        </form>
                    </div>

                    {/* Footer */}
                    <div className="login-footer">
                        <p>&copy; 2024 Inasoft.id. All rights reserved.</p>
                        <Link href="/" target="_blank">
                            <i className="fas fa-globe"></i> Visit Website
                        </Link>
                    </div>
                </div>
            </div>

            <style>{`
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                html, body, #app {
                    height: 100%;
                    margin: 0;
                }

                body {
                    font-family: 'Montserrat', sans-serif;
                    background: linear-gradient(135deg, #1E3C9E 0%, #2d5cb8 100%);
                    min-height: 100vh;
                }

                #app {
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .login-container {
                    width: 100%;
                    max-width: 420px;
                    padding: 20px;
                }

                .login-box {
                    background: white;
                    border-radius: 12px;
                    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
                    overflow: hidden;
                }

                .login-header {
                    background: linear-gradient(135deg, #1E3C9E 0%, #2d5cb8 100%);
                    color: white;
                    padding: 32px 24px;
                    text-align: center;
                }

                .login-header h1 {
                    font-size: 26px;
                    margin-bottom: 8px;
                    font-weight: 700;
                }

                .login-header p {
                    font-size: 14px;
                    opacity: 0.9;
                }

                .login-header i {
                    font-size: 42px;
                    margin-bottom: 14px;
                    display: block;
                }

                .login-body {
                    padding: 28px;
                }

                .form-group {
                    margin-bottom: 18px;
                }

                .form-group label {
                    display: block;
                    margin-bottom: 8px;
                    font-weight: 600;
                    color: #333;
                    font-size: 14px;
                }

                .form-group input {
                    width: 100%;
                    padding: 12px 14px;
                    border: 2px solid #eee;
                    border-radius: 6px;
                    font-size: 14px;
                    font-family: 'Montserrat', sans-serif;
                    transition: all 0.3s ease;
                }

                .form-group input:focus {
                    outline: none;
                    border-color: #1E3C9E;
                    box-shadow: 0 0 0 3px rgba(30, 60, 158, 0.1);
                }

                .form-group input::placeholder {
                    color: #999;
                }

                .btn-login {
                    width: 100%;
                    padding: 12px;
                    background: linear-gradient(135deg, #1E3C9E 0%, #2d5cb8 100%);
                    color: white;
                    border: none;
                    border-radius: 6px;
                    font-size: 14px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    margin-top: 10px;
                }

                .btn-login:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 5px 20px rgba(30, 60, 158, 0.4);
                }

                .btn-login:active {
                    transform: translateY(0);
                }

                .btn-login:disabled {
                    opacity: 0.7;
                    cursor: not-allowed;
                }

                /* Alert Messages */
                .alert {
                    padding: 12px 14px;
                    border-radius: 6px;
                    margin-bottom: 18px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    font-size: 13px;
                    font-weight: 500;
                }

                .alert-success {
                    background: #d4edda;
                    color: #155724;
                    border: 1px solid #c3e6cb;
                }

                .alert-error {
                    background: #f8d7da;
                    color: #721c24;
                    border: 1px solid #f5c6cb;
                }

                .alert i {
                    font-size: 18px;
                }

                .login-footer {
                    text-align: center;
                    padding: 16px;
                    background: #f8f9fa;
                    border-top: 1px solid #eee;
                }

                .login-footer p {
                    color: #666;
                    font-size: 12px;
                    margin-bottom: 6px;
                }

                .login-footer a {
                    color: #1E3C9E;
                    text-decoration: none;
                    font-weight: 600;
                    font-size: 13px;
                }

                .login-footer a:hover {
                    text-decoration: underline;
                }

                .demo-credentials {
                    background: #f0f4ff;
                    border: 1px solid #d0deff;
                    border-radius: 6px;
                    padding: 12px;
                    margin-top: 16px;
                    font-size: 12px;
                    color: #333;
                }

                .demo-credentials strong {
                    color: #1E3C9E;
                    font-weight: 600;
                }

                .demo-credentials p {
                    margin: 4px 0;
                }

                /* Input Icon */
                .input-wrapper {
                    position: relative;
                }

                .input-wrapper i {
                    position: absolute;
                    left: 12px;
                    top: 13px;
                    color: #999;
                    font-size: 14px;
                    pointer-events: none;
                }

                .input-wrapper input {
                    padding-left: 38px;
                }

                @media (max-width: 600px) {
                    .login-container {
                        max-width: 100%;
                    }

                    .login-header {
                        padding: 30px 20px;
                    }

                    .login-header h1 {
                        font-size: 24px;
                    }

                    .login-body {
                        padding: 25px;
                    }
                }
            `}</style>
        </>
    );
}
