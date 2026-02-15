<!-- Login Modal - COMPLETELY REDESIGNED to match Sign Up -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);">
            <div class="row g-0">
                <!-- Left Side - Brand Panel -->
                <div class="col-lg-5 d-none d-lg-block" style="background: linear-gradient(145deg, #0f2a3f 0%, #1a4b6d 100%);">
                    <div class="p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-heartbeat text-white me-2" style="font-size: 1.8rem;"></i>
                            <span class="text-white fw-bold" style="font-size: 1.4rem;">Life<span style="color: #7dd3fc;">Sync</span></span>
                        </div>
                        
                        <div class="mt-4">
                            <h4 class="text-white fw-bold mb-3">Welcome back!</h4>
                            <p class="text-white-50 small mb-4" style="line-height: 1.6;">Access your dashboard to manage transplants, view matches, and connect with partner hospitals.</p>
                        </div>
                        
                        <div class="mt-auto">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white-10 rounded-circle p-2 me-2" style="background: rgba(255,255,255,0.1);">
                                    <i class="fas fa-check-circle text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">6+ partner hospitals</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white-10 rounded-circle p-2 me-2" style="background: rgba(255,255,255,0.1);">
                                    <i class="fas fa-check-circle text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">248 transplant specialists</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="bg-white-10 rounded-circle p-2 me-2" style="background: rgba(255,255,255,0.1);">
                                    <i class="fas fa-check-circle text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">12.4k+ transplants</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-2">
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <i class="fas fa-quote-right text-white-50" style="font-size: 1rem;"></i>
                                </div>
                                <span class="text-white-75 small fst-italic" style="color: rgba(255,255,255,0.7);">The best transplant management system we've used</span>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <div class="me-2">
                                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50&q=80" alt="Dr. Rodriguez" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">— Dr. Michael Rodriguez, UMC</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Login Form - VERTICALLY CENTERED -->
                <div class="col-lg-7">
                    <div class="p-4 p-lg-5 d-flex flex-column justify-content-center" style="min-height: 500px;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="fw-bold mb-0" style="color: var(--icy-blue-800);">Welcome back</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form id="loginForm" action="login.php" method="POST">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-envelope text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="email" class="form-control bg-light border-0" id="loginEmail" name="email" placeholder="Email address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-lock text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="password" class="form-control bg-light border-0" id="loginPassword" name="password" placeholder="Password" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="rememberMe" name="remember" style="border: 2px solid var(--icy-blue-300); width: 1.1rem; height: 1.1rem; cursor: pointer;">
                                        <label class="form-check-label" for="rememberMe" style="color: var(--gray-700); font-size: 0.85rem;">Remember me</label>
                                    </div>
                                    <a href="#" class="small" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" data-bs-dismiss="modal">
                                        Forgot password?
                                    </a>
                                </div>
                                
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 0.75rem; font-size: 1rem; background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%); border: none;">
                                        <i class="fas fa-sign-in-alt me-2"></i> Log in
                                    </button>
                                </div>
                                
                                <div class="col-12 text-center mt-3">
                                    <span style="color: var(--gray-600); font-size: 0.85rem;">Don't have an account?</span>
                                    <a href="#" class="fw-bold ms-1" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signupModal">
                                        Sign up free
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0" style="color: var(--icy-blue-800);">Reset password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-key fa-2x" style="color: var(--icy-blue-600);"></i>
                    </div>
                    <p class="small" style="color: var(--gray-700);">Enter your email address and we'll send you a link to reset your password.</p>
                </div>
                
                <form>
                    <div class="input-group mb-4">
                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                            <i class="fas fa-envelope text-muted" style="font-size: 0.9rem;"></i>
                        </span>
                        <input type="email" class="form-control bg-light border-0" placeholder="Your email address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 0.75rem; font-size: 0.95rem; background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%); border: none;">
                        Send reset link
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="#" class="small" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-arrow-left me-1"></i> Back to login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0" style="color: var(--icy-blue-800);">Reset password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-key fa-2x" style="color: var(--icy-blue-600);"></i>
                    </div>
                    <p class="small" style="color: var(--gray-700);">Enter your email address and we'll send you a link to reset your password.</p>
                </div>
                
                <form>
                    <div class="input-group mb-4">
                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                            <i class="fas fa-envelope text-muted" style="font-size: 0.9rem;"></i>
                        </span>
                        <input type="email" class="form-control bg-light border-0" placeholder="Your email address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 0.75rem; font-size: 0.95rem; background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%); border: none;">
                        Send reset link
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="#" class="small" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-arrow-left me-1"></i> Back to login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0" style="color: var(--icy-blue-800);">Reset password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-key fa-2x" style="color: var(--icy-blue-600);"></i>
                    </div>
                    <p class="small" style="color: var(--gray-700);">Enter your email address and we'll send you a link to reset your password.</p>
                </div>
                
                <form>
                    <div class="input-group mb-4">
                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                            <i class="fas fa-envelope text-muted" style="font-size: 0.9rem;"></i>
                        </span>
                        <input type="email" class="form-control bg-light border-0" placeholder="Your email address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 0.75rem; font-size: 0.95rem; background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%); border: none;">
                        Send reset link
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="#" class="small" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-arrow-left me-1"></i> Back to login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Signup Modal - COMPLETELY REDESIGNED -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0" style="border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);">
            <div class="row g-0">
                <!-- Left Side - Brand Panel -->
                <div class="col-lg-5 d-none d-lg-block" style="background: linear-gradient(145deg, #0f2a3f 0%, #1a4b6d 100%);">
                    <div class="p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-heartbeat text-white me-2" style="font-size: 1.8rem;"></i>
                            <span class="text-white fw-bold" style="font-size: 1.4rem;">Life<span style="color: #7dd3fc;">Sync</span></span>
                        </div>
                        
                        <div class="mt-4">
                            <h4 class="text-white fw-bold mb-3">Join the network</h4>
                            <p class="text-white-50 small mb-4" style="line-height: 1.6;">Connect with 6+ partner hospitals and 248 transplant specialists nationwide.</p>
                        </div>
                        
                        <div class="mt-auto">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-white-10 rounded-circle p-2 me-2" style="background: rgba(255,255,255,0.1);">
                                    <i class="fas fa-check-circle text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">Free for healthcare professionals</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="bg-white-10 rounded-circle p-2 me-2" style="background: rgba(255,255,255,0.1);">
                                    <i class="fas fa-clock text-white" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">Takes less than 2 minutes</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-2">
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <i class="fas fa-quote-right text-white-50" style="font-size: 1rem;"></i>
                                </div>
                                <span class="text-white-75 small fst-italic" style="color: rgba(255,255,255,0.7);">LifeSync reduced our waitlist by 40%</span>
                            </div>
                            <div class="d-flex align-items-center mt-2">
                                <div class="me-2">
                                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50&q=80" alt="Dr. Chen" class="rounded-circle" style="width: 24px; height: 24px; object-fit: cover;">
                                </div>
                                <span class="text-white-75 small" style="color: rgba(255,255,255,0.8);">— Dr. Sarah Chen, City General</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Sign Up Form -->
                <div class="col-lg-7">
                    <div class="p-4 p-lg-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="fw-bold mb-0" style="color: var(--icy-blue-800);">Create account</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form id="signupForm" action="register_handler.php" method="POST">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-user text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="text" class="form-control bg-light border-0" id="signupName" name="full_name" placeholder="Full name" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-envelope text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="email" class="form-control bg-light border-0" id="signupEmail" name="email" placeholder="Email address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-phone-alt text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="tel" class="form-control bg-light border-0" id="signupPhone" name="phone" placeholder="Phone number" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-map-marker-alt text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="text" class="form-control bg-light border-0" id="signupAddress" name="address" placeholder="Address" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-lock text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="password" class="form-control bg-light border-0" id="signupPassword" name="password" placeholder="Password" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 px-3" style="border-radius: 0.75rem 0 0 0.75rem;">
                                            <i class="fas fa-check-circle text-muted" style="font-size: 0.9rem;"></i>
                                        </span>
                                        <input type="password" class="form-control bg-light border-0" id="signupConfirmPassword" name="confirm_password" placeholder="Confirm" required style="padding: 0.7rem 1rem; border-radius: 0 0.75rem 0.75rem 0; font-size: 0.95rem;">
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <div class="d-flex align-items-center">
                                        <input type="checkbox" class="form-check-input me-2" id="agreeTerms" required style="border: 2px solid var(--icy-blue-300); width: 1.1rem; height: 1.1rem; cursor: pointer;">
                                        <label class="form-check-label" for="agreeTerms" style="color: var(--gray-700); font-size: 0.85rem;">
                                            I accept the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal" data-bs-dismiss="modal" style="color: var(--icy-blue-600); font-weight: 600; text-decoration: none;">Terms</a> and <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal" data-bs-dismiss="modal" style="color: var(--icy-blue-600); font-weight: 600; text-decoration: none;">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 0.75rem; font-size: 1rem; background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%); border: none;">
                                        Sign up for free
                                    </button>
                                </div>
                                
                                <div class="col-12 text-center mt-3">
                                    <span style="color: var(--gray-600); font-size: 0.85rem;">Already registered?</span>
                                    <a href="#" class="fw-bold ms-1" style="color: var(--icy-blue-600); font-size: 0.85rem; text-decoration: none;" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">Log in</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms of Service Modal - WITH BACK TO SIGNUP BUTTON -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title" id="termsModalLabel"><i class="fas fa-file-contract me-2"></i> Terms of Service</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small">Effective Date: March 1, 2024</p>
                
                <h6 class="fw-bold mt-3">1. Acceptance of Terms</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">Welcome to LifeSync Transplant System. By accessing or using our platform, you agree to be bound by these Terms of Service. If you do not agree to all terms, you may not access or use our services.</p>
                
                <h6 class="fw-bold mt-3">2. Description of Service</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">LifeSync provides a transplant management platform connecting hospitals, donors, recipients, and medical professionals. Our services include waitlist management, donor-recipient matching, outcome tracking, and analytics.</p>
                
                <h6 class="fw-bold mt-3">3. User Accounts</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">You are responsible for maintaining the confidentiality of your account credentials. You must provide accurate, current, and complete information. You are solely responsible for all activities that occur under your account.</p>
                
                <h6 class="fw-bold mt-3">4. Acceptable Use</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">You agree not to:</p>
                <ul style="font-size: 0.9rem; color: var(--gray-700);">
                    <li>Use the service for any illegal purpose</li>
                    <li>Share false or misleading medical information</li>
                    <li>Attempt to gain unauthorized access to other accounts</li>
                    <li>Interfere with the proper functioning of the platform</li>
                    <li>Upload malicious code or attempt to breach security measures</li>
                </ul>
                
                <h6 class="fw-bold mt-3">5. Medical Disclaimer</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">LifeSync is a management tool and does not provide medical advice. All medical decisions should be made by qualified healthcare professionals. We do not guarantee transplant matches or outcomes.</p>
                
                <h6 class="fw-bold mt-3">6. Privacy and Data Protection</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We are committed to protecting your privacy. All personal and medical information is handled in accordance with our Privacy Policy and applicable laws including HIPAA.</p>
                
                <h6 class="fw-bold mt-3">7. Intellectual Property</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">All content, features, and functionality of the platform are owned by LifeSync and protected by copyright, trademark, and other intellectual property laws.</p>
                
                <h6 class="fw-bold mt-3">8. Termination</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We reserve the right to suspend or terminate accounts that violate these terms or for any other reason at our discretion. You may delete your account at any time.</p>
                
                <h6 class="fw-bold mt-3">9. Limitation of Liability</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">To the maximum extent permitted by law, LifeSync shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the platform.</p>
                
                <h6 class="fw-bold mt-3">10. Changes to Terms</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We may modify these terms at any time. Continued use of the platform after changes constitutes acceptance of the modified terms.</p>
                
                <h6 class="fw-bold mt-3">11. Contact Information</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">For questions about these Terms, contact us at legal@lifesync-transplant.org or (555) 123-4567.</p>
                
                <p class="mt-4 fst-italic small text-muted">By creating an account, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signupModal">
                    <i class="fas fa-arrow-left me-2"></i> Back to Sign Up
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Privacy Policy Modal - WITH BACK TO SIGNUP BUTTON -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0" style="border-radius: 1.25rem; border: 2px solid var(--icy-blue-200);">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--icy-blue-600) 0%, var(--icy-blue-800) 100%);">
                <h5 class="modal-title" id="privacyModalLabel"><i class="fas fa-shield-alt me-2"></i> Privacy Policy</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small">Effective Date: March 1, 2024 | Last Updated: March 1, 2024</p>
                
                <h6 class="fw-bold mt-3">1. Introduction</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">LifeSync Transplant System ("LifeSync," "we," "us," or "our") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our transplant management platform.</p>
                
                <h6 class="fw-bold mt-3">2. Information We Collect</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);"><span class="fw-bold">Personal Information:</span> Name, email address, phone number, physical address, professional credentials, and account credentials.</p>
                <p style="font-size: 0.9rem; color: var(--gray-700);"><span class="fw-bold">Medical Information:</span> Transplant history, donor/recipient status, medical records you choose to upload, compatibility data, and waitlist information.</p>
                <p style="font-size: 0.9rem; color: var(--gray-700);"><span class="fw-bold">Usage Data:</span> IP address, browser type, pages visited, time spent on platform, and referral sources.</p>
                
                <h6 class="fw-bold mt-3">3. How We Use Your Information</h6>
                <ul style="font-size: 0.9rem; color: var(--gray-700);">
                    <li>To provide and maintain our transplant matching services</li>
                    <li>To facilitate communication between hospitals and medical professionals</li>
                    <li>To improve and personalize user experience</li>
                    <li>To generate anonymized analytics and outcome reports</li>
                    <li>To comply with legal obligations and healthcare regulations</li>
                    <li>To protect against unauthorized access and security threats</li>
                </ul>
                
                <h6 class="fw-bold mt-3">4. HIPAA Compliance</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">LifeSync is committed to full compliance with the Health Insurance Portability and Accountability Act (HIPAA). We implement administrative, physical, and technical safeguards to protect Protected Health Information (PHI). We execute Business Associate Agreements (BAAs) with all covered entities.</p>
                
                <h6 class="fw-bold mt-3">5. Information Sharing and Disclosure</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We do not sell your personal information. We may share information:</p>
                <ul style="font-size: 0.9rem; color: var(--gray-700);">
                    <li>With partner hospitals as necessary for transplant coordination</li>
                    <li>With your explicit consent</li>
                    <li>To comply with legal requirements</li>
                    <li>With service providers who assist in platform operations (under confidentiality agreements)</li>
                </ul>
                
                <h6 class="fw-bold mt-3">6. Data Security</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We implement industry-standard security measures including:</p>
                <ul style="font-size: 0.9rem; color: var(--gray-700);">
                    <li>256-bit AES encryption for data at rest</li>
                    <li>TLS 1.3 for data in transit</li>
                    <li>Multi-factor authentication options</li>
                    <li>Regular security audits and penetration testing</li>
                    <li>Access controls and activity logging</li>
                </ul>
                
                <h6 class="fw-bold mt-3">7. Data Retention</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We retain your information for as long as your account is active or as needed to provide services. Medical records are retained in accordance with applicable laws and regulations. You may request deletion of your account and associated data.</p>
                
                <h6 class="fw-bold mt-3">8. Your Rights</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">You have the right to:</p>
                <ul style="font-size: 0.9rem; color: var(--gray-700);">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Export your data</li>
                    <li>Opt out of non-essential communications</li>
                </ul>
                
                <h6 class="fw-bold mt-3">9. Cookies and Tracking</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We use essential cookies to maintain session state and security. We do not use tracking cookies for advertising. You may disable cookies in your browser settings, though this may affect platform functionality.</p>
                
                <h6 class="fw-bold mt-3">10. Children's Privacy</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">Our services are not directed to individuals under 18. We do not knowingly collect information from minors. If you believe a minor has provided us with personal information, contact us immediately.</p>
                
                <h6 class="fw-bold mt-3">11. International Data Transfers</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">Your information may be processed in the United States. By using our platform, you consent to this transfer. We implement Standard Contractual Clauses for international data transfers.</p>
                
                <h6 class="fw-bold mt-3">12. Breach Notification</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">In the event of a data breach affecting your personal information, we will notify you within 72 hours of discovery and provide information about the scope of the breach and steps taken to address it.</p>
                
                <h6 class="fw-bold mt-3">13. Changes to This Policy</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">We may update this Privacy Policy periodically. Material changes will be notified via email or platform notification. Continued use of the platform after changes constitutes acceptance.</p>
                
                <h6 class="fw-bold mt-3">14. Contact Us</h6>
                <p style="font-size: 0.9rem; color: var(--gray-700);">
                    <span class="fw-bold">Email:</span> privacy@lifesync-transplant.org<br>
                    <span class="fw-bold">Phone:</span> (555) 123-4567<br>
                    <span class="fw-bold">Mail:</span> 123 Medical Center Drive, Health City, HC 12345<br>
                    <span class="fw-bold">Data Protection Officer:</span> dpo@lifesync-transplant.org
                </p>
                
                <p class="mt-4 fst-italic small text-muted">By creating an account, you acknowledge that you have read and understood this Privacy Policy and consent to the collection and use of your information as described herein.</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#signupModal">
                    <i class="fas fa-arrow-left me-2"></i> Back to Sign Up
                </button>
            </div>
        </div>
    </div>
</div>