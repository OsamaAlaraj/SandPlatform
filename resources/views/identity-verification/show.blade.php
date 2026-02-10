@php use Mcamara\LaravelLocalization\Facades\LaravelLocalization; @endphp

<x-app-layout>
    @section('title', __('messages.identity_verification'))
    
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/identity-verification.css') }}">
    @endpush

    <div class="identity-verification-container">
        <!-- Header with back button -->
        <div class="identity-verification-header">
            <a href="{{ route('donor.profile') }}" class="identity-verification-back-link">
                <i class="bi bi-arrow-right"></i> {{ __('messages.back') }}
            </a>
        </div>

        <!-- Main form container -->
        <div class="identity-verification-form-container">
            <h1 class="identity-verification-form-title">{{ __('messages.identity_verification') }}</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">{{ session('warning') }}</div>
            @endif

            @if($verification)
                <!-- Show verification status -->
                <div class="identity-verification-status">
                    @if($verification->isApproved())
                        <div class="identity-verification-status-card approved">
                            <div class="identity-verification-status-icon">✓</div>
                            <h3>{{ __('messages.verification_approved') }}</h3>
                            <p>{{ __('messages.verification_approved_message') }}</p>
                        </div>
                    @elseif($verification->isRejected())
                        <div class="identity-verification-status-card rejected">
                            <div class="identity-verification-status-icon">✗</div>
                            <h3>{{ __('messages.verification_rejected') }}</h3>
                            <p>{{ $verification->rejection_reason }}</p>
                            <a href="{{ route('identity-verification.show') }}" class="btn">{{ __('messages.resubmit_verification') }}</a>
                        </div>
                    @else
                        <div class="identity-verification-status-card pending">
                            <div class="identity-verification-status-icon">⏳</div>
                            <h3>{{ __('messages.verification_pending') }}</h3>
                            <p>{{ __('messages.verification_pending_message') }}</p>
                        </div>
                    @endif
                </div>
            @else
                <!-- Verification form -->
                <form method="POST" action="{{ route('identity-verification.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- ID upload section -->
                    <div class="identity-verification-upload-section">
                        <h3 class="identity-verification-upload-title">{{ __('messages.upload_id_images') }}</h3>
                        <p class="identity-verification-upload-subtitle">
                            {{ __('messages.upload_id_subtitle') }}
                        </p>

                        <!-- Container for side-by-side ID uploads -->
                        <div class="identity-verification-id-upload-container">
                            <!-- Front side upload -->
                            <div class="identity-verification-upload-area" onclick="document.getElementById('id_front').click()">
                                <div class="identity-verification-upload-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 10V9C7 6.79086 8.79086 5 11 5H13C15.2091 5 17 6.79086 17 9V10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 15V11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 13L12 11L14 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 12V19C5 20.1046 5.89543 21 7 21H17C18.1046 21 19 20.1046 19 19V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <p class="identity-verification-upload-text">{{ __('messages.front_side') }}</p>
                                <input type="file" id="id_front" name="id_front" accept="image/*" hidden required />
                                @error('id_front')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Back side upload -->
                            <div class="identity-verification-upload-area" onclick="document.getElementById('id_back').click()">
                                <div class="identity-verification-upload-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 10V9C7 6.79086 8.79086 5 11 5H13C15.2091 5 17 6.79086 17 9V10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M12 15V11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 13L12 11L14 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M5 12V19C5 20.1046 5.89543 21 7 21H17C18.1046 21 19 20.1046 19 19V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <p class="identity-verification-upload-text">{{ __('messages.back_side') }}</p>
                                <input type="file" id="id_back" name="id_back" accept="image/*" hidden required />
                                @error('id_back')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Form submit button -->
                    <div class="identity-verification-submit-btn-container">
                        <button type="submit" class="identity-verification-submit-btn">{{ __('messages.submit') }}</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        // Handle file upload preview
        function handleFilePreview(input, previewContainer) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Remove existing preview if any
                    const existingPreview = previewContainer.querySelector('.file-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }
                    
                    // Create preview element
                    const preview = document.createElement('div');
                    preview.className = 'file-preview';
                    preview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-top: 10px;">
                        <p style="margin-top: 5px; font-size: 12px; color: #4CAF50;">✓ تم رفع الصورة</p>
                    `;
                    
                    previewContainer.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        }

        // Add event listeners when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const frontInput = document.getElementById('id_front');
            const backInput = document.getElementById('id_back');
            
            if (frontInput) {
                frontInput.addEventListener('change', function() {
                    handleFilePreview(this, this.parentElement);
                });
            }
            
            if (backInput) {
                backInput.addEventListener('change', function() {
                    handleFilePreview(this, this.parentElement);
                });
            }
        });
    </script>

    <style>
        .main-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            font-family: 'Noto Kufi Arabic', sans-serif;
        }

        #header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
        }

        .lang-switch {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            color: white;
            font-weight: 500;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 700;
        }

        .upload-section {
            margin-bottom: 30px;
        }

        .upload-title {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
            font-weight: 600;
        }

        .upload-subtitle {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .id-upload-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .upload-area:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .upload-icon {
            color: #999;
            margin-bottom: 10px;
        }

        .upload-text {
            color: #666;
            font-weight: 500;
            margin: 0;
        }

        .submit-btn-container {
            text-align: center;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .verification-status {
            text-align: center;
        }

        .status-card {
            padding: 40px;
            border-radius: 15px;
            margin: 20px 0;
        }

        .status-card.approved {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .status-card.rejected {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .status-card.pending {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }

        .status-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .status-card h3 {
            margin-bottom: 10px;
            font-size: 24px;
        }

        .status-card p {
            margin-bottom: 20px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .id-upload-container {
                grid-template-columns: 1fr;
            }
            
            .form-container {
                padding: 20px;
                margin: 10px;
            }
        }
    </style>
</x-app-layout>
