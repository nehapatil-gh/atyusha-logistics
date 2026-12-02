@extends('layouts.app')

@section('title', 'Contact | ATYUSHA LOGISTICS LLP')
@section('meta_description', 'Share your requirements and our team will get back to you.')

@section('content')
    <section class="contact-hero" aria-labelledby="contact-hero-title">
        <div class="container contact-hero__inner">
            <p class="eyebrow contact-hero__eyebrow">CONTACT</p>
            <h1 id="contact-hero-title">Let’s get your cargo moving.</h1>
            <p>Share your requirements and our team will get back to you.</p>
        </div>
    </section>

    <section class="contact-workspace" aria-label="Contact and quotation request">
        <div class="container contact-workspace__grid">
            <div class="contact-information">
                <p class="eyebrow">GET IN TOUCH</p>
                <h2>Talk logistics with our team.</h2>

                <div class="contact-information__groups">
                    <section class="contact-detail" aria-labelledby="contact-phone-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M7.2 3.8 4.5 5.2c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-phone-heading">Phone</h3>
                            <ul>
                                <li><a href="tel:+91985032058">+91 985032058</a></li>
                                <li><a href="tel:+91712392332">+91 712392332</a></li>
                                <li><a href="tel:+91970247847">+91 970247847</a></li>
                            </ul>
                        </div>
                    </section>

                    <section class="contact-detail" aria-labelledby="contact-email-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M3.5 6.5h17v11h-17zM4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-email-heading">Email</h3>
                            <a href="mailto:AtyushaLogistics2@gmail.com">AtyushaLogistics2@gmail.com</a>
                        </div>
                    </section>

                    <section class="contact-detail" aria-labelledby="contact-office-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" />
                                <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-office-heading">Office</h3>
                            <p>Office No. 39, Mahaganapati Vyapar Sankul, Ranjangaon Ganpati, Pune, Maharashtra – 412209, India</p>
                        </div>
                    </section>

                    <section class="contact-detail" aria-labelledby="contact-social-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="4" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.7" />
                                <circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.7" />
                                <circle cx="17.5" cy="6.8" r="1" fill="currentColor" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-social-heading">Social</h3>
                            <a href="https://www.instagram.com/vakratundtransport2791/" target="_blank" rel="noopener noreferrer">Instagram</a>
                        </div>
                    </section>
                </div>
            </div>

            <section class="quotation-card" id="quote" aria-labelledby="quotation-title">
                <div class="quotation-card__heading">
                    <p class="eyebrow">REQUEST A QUOTATION</p>
                    <h2 id="quotation-title">Request a quotation</h2>
                    <p>Complete the details below to help us understand your requirements.</p>
                </div>

                @if (session('success'))
                    <div class="form-alert form-alert--success" role="status">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="form-alert form-alert--error" role="alert">{{ session('error') }}</div>
                @endif

                @if (session('warning'))
                    <div class="form-alert form-alert--warning" role="alert">{{ session('warning') }}</div>
                @endif

                @if ($errors->any())
                    <div class="form-alert form-alert--error" role="alert">
                        <p>Please review the highlighted fields:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="quotation-form" action="{{ route('contact.submit') }}" method="POST" data-submit-once>
                    @csrf
                    <div class="quotation-form__grid">
                        <div class="form-field">
                            <div class="form-field__control">
                                <input id="contact-name" name="name" type="text" placeholder=" " value="{{ old('name') }}" autocomplete="name" aria-describedby="contact-name-feedback" data-live-validate required @error('name') aria-invalid="true" @enderror>
                                <label for="contact-name">Your name <span>*</span></label>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6" /><path d="M5.5 20c.5-3.4 2.8-5.3 6.5-5.3s6 1.9 6.5 5.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                            </div>
                            @error('name')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-name-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field">
                            <div class="form-field__control">
                                <input id="contact-phone" name="phone" type="tel" placeholder=" " value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" pattern="(?:(?:\+|00)91(?:\s|\.|-)?)?0?[6-9](?:(?:\s|\.|-)*\d){9}" maxlength="30" aria-describedby="contact-phone-feedback" data-live-validate required @error('phone') aria-invalid="true" @enderror>
                                <label for="contact-phone">Phone <span>*</span></label>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7.2 3.8-2.7 1.4c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            @error('phone')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-phone-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field">
                            <div class="form-field__control">
                                <input id="contact-email" name="email" type="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" aria-describedby="contact-email-feedback" data-live-validate @error('email') aria-invalid="true" @enderror>
                                <label for="contact-email">Email</label>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.6" /><path d="m5 7 7 5.5L19 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            @error('email')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-email-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field">
                            <div class="form-field__control">
                                <input id="contact-company" name="company" type="text" placeholder=" " value="{{ old('company') }}" autocomplete="organization" aria-describedby="contact-company-feedback" data-live-validate @error('company') aria-invalid="true" @enderror>
                                <label for="contact-company">Company</label>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V6.5L12 3l8 3.5V20M2.5 20h19M8 8h1m6 0h1M8 11.5h1m6 0h1M8 15h1m6 0h1m-4.5 5v-4h3v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            @error('company')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-company-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field quotation-form__field--full">
                            <label class="form-field__static-label" for="contact-service">Service required</label>
                            <div class="form-field__control form-field__control--select">
                                <select id="contact-service" name="service" aria-describedby="contact-service-feedback" data-live-validate @error('service') aria-invalid="true" @enderror>
                                    <option value="" @selected(old('service') === null || ! in_array(old('service'), $services, true))>Select a service</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                                    @endforeach
                                </select>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 9 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                            </div>
                            @error('service')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-service-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field quotation-form__field--full">
                            <label class="form-field__static-label" for="contact-details">Requirement details</label>
                            <textarea id="contact-details" name="details" rows="5" placeholder="Origin, destination, cargo, timeline, etc." aria-describedby="contact-details-feedback" data-live-validate @error('details') aria-invalid="true" @enderror>{{ old('details') }}</textarea>
                            @error('details')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-details-feedback" data-field-feedback aria-live="polite"></p>
                        </div>

                        <div class="form-field quotation-form__field--full">
                            <div class="form-field__control">
                                <input id="contact-website" name="website" type="url" placeholder=" " value="{{ old('website') }}" autocomplete="url" aria-describedby="contact-website-feedback" data-live-validate @error('website') aria-invalid="true" @enderror>
                                <label for="contact-website">Website</label>
                                <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.5" /><path d="M3.8 12h16.4M12 3.5c2.1 2.3 3.1 5.1 3.1 8.5s-1 6.2-3.1 8.5C9.9 18.2 8.9 15.4 8.9 12s1-6.2 3.1-8.5Z" stroke="currentColor" stroke-width="1.5" /></svg>
                            </div>
                            @error('website')<p class="form-field__error">{{ $message }}</p>@enderror
                            <p class="form-field__feedback" id="contact-website-feedback" data-field-feedback aria-live="polite"></p>
                        </div>
                    </div>

                    <p class="quotation-form__disclaimer">Please do not submit sensitive or confidential information in this form.</p>
                    <button class="quotation-form__submit" type="submit" data-loading-label="Sending request...">
                        <span data-submit-label>Submit Request</span>
                        <span class="submit-arrow" aria-hidden="true">↗</span>
                        <span class="submit-spinner" aria-hidden="true"></span>
                    </button>
                </form>
            </section>
        </div>
    </section>
@endsection
