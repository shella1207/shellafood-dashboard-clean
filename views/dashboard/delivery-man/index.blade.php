@extends('layouts.admin.app')

@section('title', translate('messages.Add new delivery-man'))


@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-header-title text-break">
                <span class="page-header-icon">
                    <img src="{{ asset('public/assets/admin/img/delivery-man.png') }}" class="w--26" alt="">
                </span>
                <span>{{ translate('messages.add_new_deliveryman') }}</span>
            </h1>
        </div>
        <!-- End Page Header -->
        <form action="{{ route('admin.users.delivery-man.store') }}" method="post" enctype="multipart/form-data"
            class="js-validate">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="card-title-icon"><i class="tio-user"></i></span>
                        <span>
                            {{ translate('general_information') }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-9">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.first_name') }}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>

                                        </label>
                                        <input type="text" name="f_name" class="form-control"
                                            placeholder="{{ translate('messages.first_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.last_name') }}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>

                                        </label>
                                        <input type="text" name="l_name" class="form-control"
                                            placeholder="{{ translate('messages.last_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.email') }}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>

                                        </label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="{{ translate('messages.Ex:') }} ex@example.com" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="phone">{{ translate('messages.phone') }}<span
                                                class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <input type="text" id="phone" name="phone" class="form-control"
                                            placeholder="{{ translate('messages.Ex:') }} 05********"
                                            pattern="^05\d{8}$"
                                            title="{{ translate('messages.phone_must_start_with_05_and_be_10_digits_long') }}"
                                            required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.deliveryman_type') }}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <select name="earning" data-placeholder="{{ translate('messages.Select_deliveryman_type') }}" required class="form-control js-select2-custom">
                                            <option value="" readonly="true" hidden="true" > {{ translate('messages.Select_deliveryman_type') }}</option>
                                            <option value="1">{{ translate('messages.freelancer') }}</option>
                                            <option value="0">{{ translate('messages.salary_based') }}</option>
                                            <option value="2">{{ translate('messages.delivery_company')}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label" for="driver_type">
                                            نوع السائق
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right" data-original-title="{{ translate('messages.Required.') }}"> *</span>
                                        </label>
                                        <select name="driver_type" id="driver_type" class="form-control js-select2-custom" required>
                                            <option value="" selected disabled>اختر نوع السائق</option>
                                            <option value="walk">مشاة</option>
                                            <option value="scooter">سكوتر</option>
                                            <option value="bicycle">دراجة</option>
                                            <option value="motorcycle">دراجة نارية</option>
                                            <option value="car">سيارة</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- Delivery Company Select (hidden by default) --}}
                                <div class="col-sm-6" id="delivery-company-field" style="display:none;">
                                    <div class="form-group mb-0">
                                        <label class="input-label" for="delivery_company_id">
                                            {{translate('messages.delivery_company')}}
                                            <span class="form-label-secondary text-danger">*</span>
                                        </label>
                                        <select name="delivery_company_id" id="delivery_company_id" class="form-control js-select2-custom">
                                            <option value="">{{translate('messages.select_delivery_company')}}</option>
                                            @foreach(\App\Models\DeliveryCompany::all() as $company)
                                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.zone') }} <span
                                                class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <select name="zone_id" class="form-control js-select2-custom" required
                                            data-placeholder="{{ translate('messages.select_zone') }}">
                                            <option value="" readonly="true" hidden="true">
                                                {{ translate('messages.select_zone') }}</option>
                                            @foreach (\App\Models\Zone::all() as $zone)
                                                @if (isset(auth('admin')->user()->zone_id))
                                                    @if (auth('admin')->user()->zone_id == $zone->id)
                                                        <option value="{{ $zone->id }}" selected>{{ $zone->name }}
                                                        </option>
                                                    @endif
                                                @else
                                                    <option value="{{ $zone->id }}">{{ $zone->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" name="vehicle_id" id="vehicle_id" value="">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="d-flex flex-column h-100">
                                <label class="text-center">{{ translate('messages.deliveryman_image') }} <small
                                        class="text-danger">* ( {{ translate('messages.ratio') }} 1:1 )</small>
                                </label>
                                <div class="text-center py-3 my-auto">
                                    <img class="img--100" id="viewer"
                                        src="{{ asset('public/assets/admin/img/admin.png') }}"
                                        alt="delivery-man image" />
                                </div>
                                <div class="custom-file">
                                    <input type="file" name="image" id="customFileEg1" class="custom-file-input"
                                        accept=".webp, .jpg, .png, .jpeg, .gif, .bmp, .tif, .tiff|image/*" required>
                                    <label class="custom-file-label"
                                        for="customFileEg1">{{ translate('messages.choose_file') }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="row g-3">
                                <div class="col-sm-6 col-lg-12">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.identity_type') }}<span
                                                class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <select required name="identity_type" data-placeholder="{{ translate('messages.select_identity_type') }}" class="form-control js-select2-custom">
                                            <option  value="" readonly="true" hidden="true"  > {{ translate('messages.select_identity_type') }}</option>
                                            <option value="passport">{{ translate('messages.passport') }}</option>
                                            <option value="driving_license">{{ translate('messages.driving_license') }} </option>
                                            <option value="nid">{{ translate('messages.nid') }}</option>
                                            <option value="store_id">{{ translate('messages.store_id') }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-12">
                                    <div class="form-group mb-0">
                                        <label class="input-label"
                                            for="exampleFormControlInput1">{{ translate('messages.identity_number') }}<span
                                                class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <input type="text" name="identity_number" class="form-control"
                                            placeholder="{{ translate('messages.Ex:') }} DH-23434-LS" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label d-flex align-items-center gap-2" for="coba">
                                            {{ translate('messages.identity_image') }}
                                            <span class="form-label-secondary" data-toggle="tooltip" data-placement="right"
                                                data-original-title="{{ translate('messages.Max_5_Identity_Images') }}">
                                                <img src="{{ asset('/public/assets/admin/img/info-circle.svg') }}"
                                                    alt="{{ translate('messages.Max_5_Identity_Images') }}">
                                            </span>
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <div class="row" id="coba"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label d-flex align-items-center gap-2" for="drivingLicenseCoba">
                                            {{ translate('messages.driving_license_image') }}
                                            <span class="form-label-secondary" data-toggle="tooltip" data-placement="right"
                                                data-original-title="{{ translate('messages.Max_5_Driving_License_Images') }}">
                                                <img src="{{ asset('/public/assets/admin/img/info-circle.svg') }}"
                                                    alt="{{ translate('messages.Max_5_Driving_License_Images') }}">
                                            </span>
                                            <span class="form-label-secondary text-danger d-none dynamic-required-badge" data-type="car"
                                                data-toggle="tooltip" data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *</span>
                                        </label>
                                        <div class="row" id="drivingLicenseCoba"></div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label d-flex align-items-center gap-2" for="driverLicenseCoba" id="vehicle-docs-label">
                                            صور المركبة/المرفقات
                                            <span class="form-label-secondary" data-toggle="tooltip" data-placement="right"
                                                data-original-title="للسكوتر/الدراجة: صورة المركبة. للسيارة: صورة السيارة + الاستمارة + التأمين">
                                                <img src="{{ asset('/public/assets/admin/img/info-circle.svg') }}"
                                                    alt="vehicle docs">
                                            </span>
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip"
                                                data-placement="right"
                                                data-original-title="{{ translate('messages.Required.') }}"> *
                                            </span>
                                        </label>
                                        <div class="row" id="driverLicenseCoba"></div>
                                    </div>
                                </div>
                                <div class="row" id="driverTypeDynamicFields">
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="scooter motorcycle car">
                                        <label class="input-label" for="plate_number">رقم اللوحة</label>
                                        <input type="text" id="plate_number" name="plate_number" class="form-control"
                                            placeholder="مثال: 1234 ABC">
                                    </div>
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="car motorcycle">
                                        <label class="form-label d-flex align-items-center gap-2" for="carRegistrationCoba">
                                            استمارة السيارة <span class="text-danger">*</span>
                                        </label>
                                        <div class="row" id="carRegistrationCoba"></div>
                                    </div>
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="car motorcycle">
                                        <label class="form-label d-flex align-items-center gap-2" for="carInsuranceCoba">
                                            تأمين السيارة <span class="text-danger">*</span>
                                        </label>
                                        <div class="row" id="carInsuranceCoba"></div>
                                    </div>
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="car">
                                        <label class="input-label" for="vehicle_make">نوع السيارة
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" id="vehicle_make" name="vehicle_make" class="form-control"
                                            placeholder="مثال: Toyota">
                                    </div>
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="car">
                                        <label class="input-label" for="vehicle_model">موديل السيارة
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" id="vehicle_model" name="vehicle_model" class="form-control"
                                            placeholder="مثال: Corolla">
                                    </div>
                                    <div class="col-md-4 mb-3 d-none dynamic-field" data-type="car">
                                        <label class="input-label" for="manufacture_year">سنة الصنع
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" min="1980" max="{{ date('Y') + 1 }}" id="manufacture_year"
                                            name="manufacture_year" class="form-control" placeholder="مثال: 2023">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="card-header mt-2">
                    <h5 class="card-title">
                        <span>{{translate('messages.tga_information')}}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="identityTypeId" class="input-lable">
                                            {{translate('messages.identity_type_id')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <select id="identityTypeSelect" name="identityTypeId" class="form-control" required>
                                            <option value="" disabled selected>Select an Identity Type</option>
                                            @foreach($identityTypesId as $identityType)
                                                <option value="{{ $identityType['id'] }}">
                                                    {{ app()->getLocale() === 'ar' ? $identityType['nameAr'] : $identityType['nameEn'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="dateOfBirth" class="input-lable">
                                            {{translate('messages.date_of_birth')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <input type="date" name="dateOfBirth" id="dateOfBirth" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="regionId" class="input-lable">
                                           {{translate('messages.region_id')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <select id="regionSelect" name="regionId" class="form-control" required>
                                            <option value="" disabled selected>Select a region</option>
                                            @foreach($regions as $region)
                                                <option value="{{ $region['id'] }}">
                                                    {{ app()->getLocale() === 'ar' ? $region['nameAr'] : $region['nameEn'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="cityId" class="input-lable">
                                            {{translate('messages.city_id')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <select id="citySelect" name="cityId" class="form-control" required>
                                            <option value="" disabled selected>Select a city</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="carTypeId" class="input-lable">
                                           {{translate('messages.vehicle_type_id')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <select id="carType" name="carTypeId" class="form-control" required>
                                            <option value="" disabled selected>Select a vehicle type</option>
                                            @foreach($vehicles as $vehicle)
                                                <option value="{{ $vehicle['id'] }}">
                                                    {{ app()->getLocale() === 'ar' ? $vehicle['nameAr'] : $vehicle['nameEn'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="carNumber" class="input-lable">
                                           {{translate('messages.vehicle_id')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <input type="text" name="carNumber" class="form-control" required="" placeholder="Ex: 1444ABC">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="vehicleSequenceNumber" class="input-lable">
                                            {{translate('messages.vehivle_sequence_number')}}
                                            <span class="form-label-secondary text-danger" data-toggle="tooltip" data-placement="right"
                                             data-original-title="Required."> *
                                            </span>
                                        </label>
                                        <input type="text" name="vehicleSequenceNumber" class="form-control" required="" placeholder="Ex: 123456789">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">
                        <span class="card-title-icon"><i class="tio-user"></i></span>
                        <span>
                            {{ translate('login_information') }}
                        </span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="mb-1">{{ translate('messages.login_information') }}</h6>
                        <p class="mb-0 text-muted">أدخل كلمة المرور وتأكيد كلمة المرور بشكل واضح قبل الحفظ.</p>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 col-12">
                            <div class="js-form-message form-group mb-0">
                                <label class="input-label"
                                    for="signupSrPassword">{{ translate('messages.password') }}<span
                                        class="form-label-secondary" data-toggle="tooltip" data-placement="right"
                                        data-original-title="{{ translate('messages.Must_contain_at_least_one_number_and_one_uppercase_and_lowercase_letter_and_symbol,_and_at_least_8_or_more_characters') }}"><img
                                            src="{{ asset('/public/assets/admin/img/info-circle.svg') }}"
                                            alt="{{ translate('messages.Must_contain_at_least_one_number_and_one_uppercase_and_lowercase_letter_and_symbol,_and_at_least_8_or_more_characters') }}"></span> <span
                                            class="form-label-secondary text-danger" data-toggle="tooltip"
                                            data-placement="right"
                                            data-original-title="{{ translate('messages.Required.') }}"> *
                                        </span></label>

                                <div class="input-group input-group-merge">
                                    <input type="password" class="js-toggle-password form-control" name="password"
                                        id="signupSrPassword" pattern=".{8,}"
                                        title="{{ translate('messages.Must_contain_at_least_one_number_and_one_uppercase_and_lowercase_letter_and_symbol,_and_at_least_8_or_more_characters') }}"
                                        placeholder="{{ translate('messages.password_length_placeholder', ['length' => '8+']) }}"
                                        aria-label="8+ characters required" required
                                        data-msg="Your password is invalid. Please try again."
                                        data-hs-toggle-password-options='{
                                    "target": [".js-toggle-password-target-1"],
                                    "defaultClass": "tio-hidden-outlined",
                                    "showClass": "tio-visible-outlined",
                                    "classChangeTarget": ".js-toggle-passowrd-show-icon-1"
                                    }'>
                                    <div class="js-toggle-password-target-1 input-group-append">
                                        <a class="input-group-text" href="javascript:;">
                                            <i class="js-toggle-passowrd-show-icon-1 tio-visible-outlined"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="js-form-message form-group mb-0">
                                <label class="input-label"
                                    for="signupSrConfirmPassword">{{ translate('messages.confirm_password') }}<span
                                        class="form-label-secondary text-danger" data-toggle="tooltip"
                                        data-placement="right"
                                        data-original-title="{{ translate('messages.Required.') }}"> *
                                    </span>
                                </label>
                                <div class="input-group input-group-merge">
                                    <input type="password" class="js-toggle-password form-control" name="confirmPassword"
                                        id="signupSrConfirmPassword" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                                        title="{{ translate('messages.Must_contain_at_least_one_number_and_one_uppercase_and_lowercase_letter_and_symbol,_and_at_least_8_or_more_characters') }}"
                                        placeholder="{{ translate('messages.password_length_placeholder', ['length' => '8+']) }}"
                                        aria-label="8+ characters required" required
                                        data-msg="Password does not match the confirm password."
                                        data-hs-toggle-password-options='{
                                        "target": [".js-toggle-password-target-2"],
                                        "defaultClass": "tio-hidden-outlined",
                                        "showClass": "tio-visible-outlined",
                                        "classChangeTarget": ".js-toggle-passowrd-show-icon-2"
                                        }'>
                                    <div class="js-toggle-password-target-2 input-group-append">
                                        <a class="input-group-text" href="javascript:;">
                                            <i class="js-toggle-passowrd-show-icon-2 tio-visible-outlined"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="btn--container justify-content-end">
                        <button type="reset" id="reset_btn"
                            class="btn btn--reset">{{ translate('messages.reset') }}</button>
                        <button type="submit" class="btn btn--primary">{{ translate('messages.submit') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('script_2')
    @php
        $dmVehicleRows = \Illuminate\Support\Facades\DB::table('d_m_vehicles')->where('status', 1)->get(['id', 'type']);
        $driverTypeVehicleMap = ['walk' => null, 'scooter' => null, 'bicycle' => null, 'motorcycle' => null, 'car' => null];
        foreach ($dmVehicleRows as $dmVehicleRow) {
            $normalizedType = mb_strtolower((string) $dmVehicleRow->type);
            if (str_contains($normalizedType, 'مشا')) {
                $driverTypeVehicleMap['walk'] = $driverTypeVehicleMap['walk'] ?? $dmVehicleRow->id;
            }
            if (str_contains($normalizedType, 'سكوتر')) {
                $driverTypeVehicleMap['scooter'] = $driverTypeVehicleMap['scooter'] ?? $dmVehicleRow->id;
            }
            if (str_contains($normalizedType, 'نارية')) {
                $driverTypeVehicleMap['motorcycle'] = $driverTypeVehicleMap['motorcycle'] ?? $dmVehicleRow->id;
            }
            if (str_contains($normalizedType, 'هوائية') || (str_contains($normalizedType, 'دراج') && !str_contains($normalizedType, 'ناري'))) {
                $driverTypeVehicleMap['bicycle'] = $driverTypeVehicleMap['bicycle'] ?? $dmVehicleRow->id;
            }
            if (str_contains($normalizedType, 'سيار')) {
                $driverTypeVehicleMap['car'] = $driverTypeVehicleMap['car'] ?? $dmVehicleRow->id;
            }
        }
    @endphp
    <script src="{{ asset('public/assets/admin/js/spartan-multi-image-picker.js') }}"></script>
    <script>
        "use strict";

        const driverTypeVehicleMap = @json($driverTypeVehicleMap);

        function showPreview(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#viewer').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function spartanConfig(fieldName) {
            return {
                fieldName: fieldName,
                maxCount: 5,
                rowHeight: '120px',
                groupClassName: 'col-6 spartan_item_wrapper size--md',
                maxFileSize: '',
                placeholderImage: {
                    image: '{{ asset('public/assets/admin/img/400x400/img2.jpg') }}',
                    width: '100%'
                },
                dropFileLabel: "Drop Here",
                onExtensionErr: function() {
                    toastr.error('{{ translate('messages.please_only_input_png_or_jpg_type_file') }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                },
                onSizeErr: function() {
                    toastr.error('{{ translate('messages.file_size_too_big') }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            };
        }

        function clearDynamicRequirements() {
            $('#driverTypeDynamicFields .dynamic-field').addClass('d-none');
            $('#plate_number, #vehicle_make, #vehicle_model, #manufacture_year').prop('required', false).val('');
            $('.dynamic-required-badge').addClass('d-none');
        }

        function applyDriverType(type) {
            clearDynamicRequirements();
            const mappedVehicleId = driverTypeVehicleMap[type] ?? '';
            $('#vehicle_id').val(mappedVehicleId);

            if (!type) {
                $('#vehicle-docs-label').text('صور المركبة/المرفقات');
                return;
            }

            $('#driverTypeDynamicFields .dynamic-field').each(function() {
                const allowedTypes = ($(this).data('type') || '').toString().split(' ');
                if (allowedTypes.includes(type)) {
                    $(this).removeClass('d-none');
                }
            });

            if (type === 'walk') {
                $('#vehicle-docs-label').text('مرفقات إضافية (اختياري)');
            } else if (type === 'scooter') {
                $('#vehicle-docs-label').text('صورة السكوتر');
            } else if (type === 'bicycle') {
                $('#vehicle-docs-label').text('صورة الدراجة');
            } else if (type === 'motorcycle') {
                $('#vehicle-docs-label').text('صورة الدراجة النارية');
                $('#plate_number').prop('required', true);
                $('.dynamic-required-badge[data-type="car"]').removeClass('d-none');
            } else if (type === 'car') {
                $('#vehicle-docs-label').text('صور السيارة/الاستمارة/التأمين');
                $('#plate_number').prop('required', true);
                $('#vehicle_make, #vehicle_model, #manufacture_year').prop('required', true);
                $('.dynamic-required-badge[data-type="car"]').removeClass('d-none');
            }
        }

        function hasUploadedImages(wrapperId) {
            return $('#' + wrapperId + ' input[type="file"][name$="[]"]').filter(function() {
                return this.files && this.files.length > 0;
            }).length > 0;
        }

        $(document).ready(function() {
            $('#delivery_company_id').select2({
                placeholder: "{{ translate('messages.select_delivery_company') }}",
                allowClear: true
            });

            $('select[name="earning"]').on('change', function() {
                if ($(this).val() === '2') {
                    $('#delivery-company-field').show();
                    $('#delivery_company_id').prop('required', true);
                } else {
                    $('#delivery-company-field').hide();
                    $('#delivery_company_id').prop('required', false).val('').trigger('change');
                }
            });

            $('#driver_type').on('change', function() {
                applyDriverType($(this).val());
            });

            $("#customFileEg1").change(function() {
                showPreview(this);
            });

            $("#coba").spartanMultiImagePicker(spartanConfig('identity_image[]'));
            $("#drivingLicenseCoba").spartanMultiImagePicker(spartanConfig('driving_license_image[]'));
            $("#driverLicenseCoba").spartanMultiImagePicker(spartanConfig('driver_license_image[]'));
            $("#carRegistrationCoba").spartanMultiImagePicker(spartanConfig('car_registration_image[]'));
            $("#carInsuranceCoba").spartanMultiImagePicker(spartanConfig('car_insurance_image[]'));

            $('#reset_btn').on('click', function() {
                $('#viewer').attr('src', '{{ asset('public/assets/admin/img/400x400/img2.jpg') }}');
                $("#coba").empty().spartanMultiImagePicker(spartanConfig('identity_image[]'));
                $("#drivingLicenseCoba").empty().spartanMultiImagePicker(spartanConfig('driving_license_image[]'));
                $("#driverLicenseCoba").empty().spartanMultiImagePicker(spartanConfig('driver_license_image[]'));
                $("#carRegistrationCoba").empty().spartanMultiImagePicker(spartanConfig('car_registration_image[]'));
                $("#carInsuranceCoba").empty().spartanMultiImagePicker(spartanConfig('car_insurance_image[]'));
                applyDriverType('');
            });

            $('.js-validate').on('submit', function(e) {
                const type = $('#driver_type').val();
                if (!type) {
                    e.preventDefault();
                    toastr.error('يرجى اختيار نوع السائق.');
                    return;
                }

                if ((type === 'scooter' || type === 'bicycle' || type === 'car' || type === 'motorcycle') && !hasUploadedImages('driverLicenseCoba')) {
                    e.preventDefault();
                    toastr.error('يرجى رفع صور المركبة المطلوبة.');
                    return;
                }

                if ((type === 'car' || type === 'motorcycle') && !hasUploadedImages('drivingLicenseCoba')) {
                    e.preventDefault();
                    toastr.error('يرجى رفع رخصة القيادة.');
                    return;
                }

                if ((type === 'car' || type === 'motorcycle') && !hasUploadedImages('carRegistrationCoba')) {
                    e.preventDefault();
                    toastr.error('يرجى رفع استمارة السيارة.');
                    return;
                }

                if ((type === 'car' || type === 'motorcycle') && !hasUploadedImages('carInsuranceCoba')) {
                    e.preventDefault();
                    toastr.error('يرجى رفع تأمين السيارة.');
                    return;
                }
            });

            applyDriverType($('#driver_type').val());
        });
    </script>
@endpush
