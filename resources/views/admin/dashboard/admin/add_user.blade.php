@extends('admin.dashboard.layouts.app')
@section('content')


    <!-- begin:: Content -->
    <style>
        .new-file-upload {
            display: block;
            width: 91px;
            height: 34px;
            position: absolute;
            top: 23px;
            font-size: 12px;
            background: #FFF;
            border-radius: 4px;
            border: 1px solid #2E3B9A;
        }

        /* Modern add-user form styling */
        .am-form .form-group.row { margin-bottom: 22px; }
        .am-form label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #6c757d;
            margin-bottom: 6px;
            text-align: right !important;
        }
        .am-form .form-group.row > [class*="col-"] { text-align: right; }
        .am-form .form-control {
            border: 1px solid #e2e6ee;
            border-radius: 8px;
            background: #f9fafc;
            padding: 10px 14px;
            font-size: 13.5px;
            color: #212529;
            transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
        }
        .am-form .form-control:focus {
            outline: none;
            background: #fff;
            border-color: #5560C4;
            box-shadow: 0 0 0 3px rgba(46, 59, 154, 0.10);
        }
        .am-form textarea.form-control { min-height: 80px; }
        .am-form input[type="file"].form-control { padding: 8px 12px; background: #fff; }
        .am-section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #2E3B9A;
            margin: 8px 0 18px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eef1f5;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .am-section-title:not(:first-of-type) { margin-top: 30px; }
    </style>
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content" style="padding:26px;">

        {{-- Modern page header --}}
        <div class="am-page-header">
            <div>
                <h2>إضافة مستخدم جديد</h2>
                <p>تسجيل حساب عميل جديد مع ملف الشركة والشهادات.</p>
            </div>
            <div>
                <a href="{{ url('/view_user') }}" class="am-btn am-btn-outline">
                    <i class="fa fa-arrow-left"></i> خلف
                </a>
            </div>
        </div>

        <div class="row text-right">
            <div class="col-lg-12">

                @if ($message = Session::get('Success') ? Session::get('Success') : Session::get('Error'))
                    @php
                        $class = Session::get('Success') ? 'success' : 'danger';
                    @endphp
                    <div class="am-card" style="padding:14px 20px;margin-bottom:16px;color:{{ $class === 'success' ? '#1a8a5c' : '#b83432' }};background:{{ $class === 'success' ? 'rgba(38,194,129,0.08)' : 'rgba(235,77,75,0.08)' }};">
                        <i class="fa fa-{{ $class === 'success' ? 'check-circle' : 'exclamation-circle' }}"></i> {{ $message }}
                    </div>
                @endif

                {{-- Form card --}}
                <div class="am-card am-form">
                    <div class="kt-portlet" style="background:transparent;box-shadow:none;border:none;margin:0;">
                        <div class="kt-portlet__head kt-portlet__head--lg" style="display:none;"></div>

                        <!--begin::Form-->
                        @php
                        $usertypes = \App\UserType::get();
                        @endphp
                        <form class="kt-form kt-form--label-right" method="POST" action="{{ route('add_user') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="kt-portlet__body" style="padding:26px;">
                                <div class="form-group row">
                                    <div class="col-lg-12">

                                        <div class="kt-input-icon kt-input-icon--right" style="margin-bottom:20px; padding-right: 31px;">

                                            <select name="user_type" id="user_type">
                                                <option value="0">اختر نوع المستخدم</option>
                                                @foreach ($usertypes as $usertype)
                                                <option value="{{$usertype->id}}">{{$usertype->name}}</option>
                                                @endforeach

                                                </select>
                                        </div>


                                    </div>
                                </div>

                                <h4 class="am-section-title"><i class="fa fa-key"></i> الوصول للحساب</h4>

                                <div class="form-group row">

                                    <div class="col-lg-4">
                                        <label for="address2">هوية الشركة:</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="order_number" name="order_number" class="form-control"
                                                placeholder="أدخل رقم هوية الشركة" required>
                                            <span id="numbererror" class="text-danger"></span>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="name">عنوان البريد الإلكتروني / اسم المستخدم</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            placeholder="أدخل عنوان البريد الالكتروني" required>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="password">كلمة المرور:</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="password" id="password" name="password" class="form-control"
                                                placeholder="أدخل كلمة المرور" required>
                                            <span class="form-text text-muted">6 أحرف على الأقل، ورقم واحد على الأقل، وحرف كبير واحد على الأقل</span>
                                        </div>
                                    </div>
                                </div>

                                <h4 class="am-section-title"><i class="fa fa-building"></i> تفاصيل الشركة</h4>

                                <div class="form-group row">

                                    <div class="col-lg-4">
                                        <label for="company_name">اسم الشركة</label>
                                        <input type="text" id="company_name" name="company_name" class="form-control"
                                            placeholder="أدخل اسم الشركة" required>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="company_address">عنوان الشركة</label>
                                        <textarea id="company_address" name="company_address" class="form-control" placeholder="أدخل عنوان الشركة" required></textarea>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="phone">رقم هاتف الشركة</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="phone" name="phone" class="form-control"
                                                placeholder="هاتف" required>
                                            <input type="hidden" name="phonecode" id="phonecode">
                                            <input type="hidden" name="phoneflag" id="phoneflag">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-6">
                                        <label for="country">الدولة</label>
                                        <input type="text" id="country" name="country" class="form-control"
                                            placeholder="أدخل البلد" required>
                                    </div>

                                    <div class="col-lg-6">
                                        <label for="director">العضو المنتدب/ الرئيس التنفيذي</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="director" name="director" class="form-control"
                                                placeholder="إدخال اسم" required>
                                        </div>

                                    </div>
                                </div>

                                <h4 class="am-section-title"><i class="fa fa-user-shield"></i> جهة الاتصال الخاصة بالآيزو</h4>

                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label for="person_iso">الشخص المسؤول عن الآيزو</label>
                                        <input type="text" id="person_iso" name="person_iso" class="form-control"
                                            placeholder="اسم شخص ISO" required>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="contact_iso" style="text-align:right;">جهة الاتصال الخاصة بمنصة ISO</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="contact_iso" name="contact_iso" class="form-control"
                                                placeholder="أدخل رقم الاتصال" required>
                                            <input type="hidden" name="isophonecode" id="isophonecode">
                                            <input type="hidden" name="isophoneflag" id="isophoneflag">
                                        </div>

                                    </div>
                                    <div class="col-lg-4">
                                        <label for="email_iso text-left" style="text-align:right;">عنوان البريد الإلكتروني الخاص بمنصة ISO</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="email" id="email_iso" name="email_iso" class="form-control"
                                                placeholder="أدخل عنوان البريد الالكتروني" required>
                                            <span class="kt-input-icon__icon kt-input-icon__icon--right"><span><i
                                                        class="la la-bookmark-o"></i></span></span>

                                        </div>
                                    </div>


                                </div>

                                <h4 class="am-section-title"><i class="fa fa-users-cog"></i> مسؤولو العمليات</h4>

                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label for="sales_process">الجهة المسؤولة عن عملية المبيعات</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="sales_process" name="sales_process"
                                                class="form-control" placeholder="إدخال اسم" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="purchasing_process">الجهة المسؤولة عن عملية الشراء</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="purchasing_process" name="purchasing_process"
                                                class="form-control" placeholder="إدخال اسم" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label class="" for="servicing_process">الجهة المسؤولة عن عملية تقديم الخدمات</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="servicing_process" name="servicing_process"
                                                class="form-control" placeholder="إدخال اسم" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label for="address1">الجهة المسؤولة عن عملية الكفاءة</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <input type="text" id="competency_process" name="competency_process"
                                                class="form-control" placeholder="إدخال اسم" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="address2">ملف الشركة / نظرة عامة على الأعمال:</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="fileInput" class="input-file" name="company_profile" required/>
                                            <label for="fileInput" class="file-label">
                                              <span class="file-text">اختيار الملف</span>
                                              <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label for="scope">نطاق الأعمال</label>
                                        <div class="kt-input-icon kt-input-icon--right">
                                            <textarea id="scope" name="scope" class="form-control" required></textarea>
                                        </div>
                                    </div>


                                </div>

                                <h4 class="am-section-title"><i class="fa fa-image"></i> وصف الشركة والشعار</h4>

                                <div class="form-group row">

                                    <div class="col-lg-9">
                                        <label for="user_image">وصف الشركة:</label>
                                        <div class="kt-input-icon kt-input-icon--right">

                                            <textarea id="Company_overview" name="Company_overview" class="form-control" placeholder="أدخل نظرة عامة على الشركة"
                                                style="height: 190px;" required></textarea>

                                        </div>

                                    </div>

                                    <div class="col-lg-3">
                                        <label for="user_image">شعار الشركة:</label>
                                        <div class="kt-input-icon kt-input-icon--right">

                                            <div id="image-preview">
                                                <label for="image-upload" id="image-label"></label>

                                                <input type="file" accept="image/*" name="user_image" id="file"
                                                    onchange="loadFile(event)" required>
                                                <p><label for="file" style="cursor: pointer;">إرفاق ملف بصيغة JPEG فقط</label>
                                                </p>
                                                <p><img id="output" width="200px" height="200px" /></p>
                                            </div>
                                        </div>

                                    </div>


                                </div>

                                <h4 class="am-section-title"><i class="fa fa-certificate"></i> شهادات الآيزو</h4>

                                <div class="form-group row">

                                    <div class="col-lg-3">
                                        <label for="iso9001_certificate">شهادة ISO9001:</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="fileInput" class="input-file" name="iso9001_certificate" accept=".pdf"/>
                                            <label for="fileInput" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso9001_renewaldate">تاريخ التدقيق الإشرافي المستحق:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso9001_renewaldate" name="iso9001_renewaldate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso9001_expirydate">تاريخ انتهاء الصلاحية:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso9001_expirydate" name="iso9001_expirydate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso9001_description">الوصف:</label>
                                        <textarea id="iso9001_description" name="iso9001_description" class="form-control"
                                            placeholder="وصف شهادة ISO9001"></textarea>
                                    </div>

                                </div>

                                <div class="form-group row">
                                
                                    <div class="col-lg-3">
                                        <label for="iso9001_audit_report">تقرير تدقيق ISO9001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso9001_audit_report" class="input-file" name="iso9001_audit_report" accept=".pdf"/>
                                            <label for="iso9001_audit_report" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso9001_audit_comment">تعليق تدقيق ISO9001</label>
                                        <textarea id="iso9001_audit_comment" name="iso9001_audit_comment" class="form-control"
                                            placeholder="تعليق تدقيق ISO9001"></textarea>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso9001_qa_agreement">اتفاقية ضمان الجودة ISO9001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso9001_qa_agreement" class="input-file" name="iso9001_qa_agreement" accept=".pdf"/>
                                            <label for="iso9001_qa_agreement" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                </div>

                                <div class="form-group row">

                                    <div class="col-lg-3">
                                        <label for="iso14001_certificate">شهادة ISO14001:</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="fileInput" class="input-file" name="iso14001_certificate" accept=".pdf"/>
                                            <label for="fileInput" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso14001_renewaldate">تاريخ التدقيق الإشرافي المستحق:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso14001_renewaldate" name="iso14001_renewaldate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso14001_expirydate">تاريخ انتهاء الصلاحية:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso14001_expirydate" name="iso14001_expirydate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso14001_description">الوصف:</label>
                                        <textarea id="iso14001_description" name="iso14001_description" class="form-control"
                                            placeholder="وصف شهادة ISO14001"></textarea>
                                    </div>

                                </div>

                                <div class="form-group row">
                                
                                    <div class="col-lg-3">
                                        <label for="iso14001_audit_report">تقرير تدقيق ISO14001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso14001_audit_report" class="input-file" name="iso14001_audit_report" accept=".pdf"/>
                                            <label for="iso14001_audit_report" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso14001_audit_comment">تعليق تدقيق ISO14001</label>
                                        <textarea id="iso14001_audit_comment" name="iso14001_audit_comment" class="form-control"
                                            placeholder="تعليق تدقيق ISO14001"></textarea>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso14001_qa_agreement">اتفاقية ضمان الجودة ISO14001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso14001_qa_agreement" class="input-file" name="iso14001_qa_agreement" accept=".pdf"/>
                                            <label for="iso14001_qa_agreement" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                </div>

                                <div class="form-group row">

                                    <div class="col-lg-3">
                                        <label for="iso45001_certificate">شهادة ISO45001:</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="fileInput" class="input-file" name="iso45001_certificate" accept=".pdf"/>
                                            <label for="fileInput" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso45001_renewaldate">تاريخ التدقيق الإشرافي المستحق:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso45001_renewaldate" name="iso45001_renewaldate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso45001_expirydate">تاريخ انتهاء الصلاحية:</label>
                                        <div class="input-group">
                                            <input type="text" id="iso45001_expirydate" name="iso45001_expirydate"
                                                class="form-control specialInput" placeholder="mm/dd/yyyy">
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label for="iso45001_description">الوصف:</label>
                                        <textarea id="iso45001_description" name="iso45001_description" class="form-control"
                                            placeholder="وصف شهادة ISO45001"></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                
                                    <div class="col-lg-3">
                                        <label for="iso45001_audit_report">تقرير تدقيق ISO45001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso45001_audit_report" class="input-file" name="iso45001_audit_report" accept=".pdf"/>
                                            <label for="iso45001_audit_report" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso45001_audit_comment">تعليق تدقيق ISO45001</label>
                                        <textarea id="iso45001_audit_comment" name="iso45001_audit_comment" class="form-control"
                                            placeholder="تعليق تدقيق ISO45001"></textarea>
                                    </div>
                                
                                    <div class="col-lg-4">
                                        <label for="iso45001_qa_agreement">اتفاقية ضمان الجودة ISO45001</label>
                                        <div class="custom-file-input-tag form-control">
                                            <input type="file" id="iso45001_qa_agreement" class="input-file" name="iso45001_qa_agreement" accept=".pdf"/>
                                            <label for="iso45001_qa_agreement" class="file-label">
                                                <span class="file-text">اختيار الملف</span>
                                                <span class="file-chosen">لم يتم اختيار ملف</span>
                                            </label>
                                        </div>
                                    </div>
                                
                                </div>


                                {{-- The standard-less Audit Report, Audit Comment and QA Agreement used to
                                     sit here, under an "Additional Documents" heading. Every standard now
                                     carries its own, so they came off both this form and the edit one. The
                                     heading went with them - the QA agreement was all it held. --}}

                                <div class="kt-portlet__foot" style="background:transparent;border-top:1px solid var(--am-border);padding:18px 22px;display:flex;justify-content:flex-end;gap:10px;">
                                    <button type="reset" class="am-btn am-btn-outline"
                                        onclick="window.location.href='{{ url('/admin') }}'">
                                        <i class="fa fa-times"></i> يلغي
                                    </button>
                                    <button type="submit" id="submit" class="am-btn am-btn-primary">
                                        <i class="fa fa-check"></i> يُقدِّم
                                    </button>
                                </div>

                        </form>

                        <!--end::Form-->
                    </div>

                    <!--end::Portlet-->

                </div>{{-- /.am-card --}}

            </div>
        </div>
    </div>

    <!-- end:: Content -->

    <script>
        var loadFile = function(event) {
            var image = document.getElementById('output');
            image.src = URL.createObjectURL(event.target.files[0]);
        };
    </script>

    <script>
        $(document).ready(function() {
            $('#iso9001_expirydate').datepicker({
                dateFormat: 'mm/dd/yyyy',
                autoclose: true,
                onSelect: function(dateText, inst) {
                    $(inst).val(dateText); // Write the value in the input
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#iso14001_expirydate').datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#iso45001_expirydate').datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true
            });
        });
    </script>

    {{-- The surveillance dates, on the same picker as the three expiry
         dates above. One block for all three rather than three more
         copies of the same four lines. --}}
    <script>
        $(document).ready(function() {
            $('#iso9001_renewaldate, #iso14001_renewaldate, #iso45001_renewaldate').datepicker({
                format: 'mm/dd/yyyy',
                autoclose: true
            });
        });
    </script>
@endsection
@section('myscript')
    @include('layouts.intlTelInput_scripts')
    <script>
        //By assad yaqoob

        var phone_input = document.querySelector("#phone");
        var phone_input_intel = window.intlTelInput(phone_input, {
            separateDialCode: true,
            customPlaceholder: function(
                selectedCountryPlaceholder,
                selectedCountryData
            ) {
                return "e.g. " + selectedCountryPlaceholder;
            },
        });

        var contact_iso_input = document.querySelector("#contact_iso");
        var contact_iso_input_intel = window.intlTelInput(contact_iso_input, {
            separateDialCode: true,
            customPlaceholder: function(
                selectedCountryPlaceholder,
                selectedCountryData
            ) {
                return "e.g. " + selectedCountryPlaceholder;
            },
        });

        $("#order_number").bind('blur', function() {
            number = $("#order_number").val();
            $.ajax({
                method: 'get',
                url: '{{ url('/check-order-number') }}',
                data: {
                    number: number
                },
                success: function(res) {
                    //  console.log(res);
                    if (res == "exists") {
                        $("#order_number").val("");
                        $("#numbererror").html("Company ID is Already taken!");
                        $('#submit').attr('disabled', 'disabled');
                    } else {
                        $("#numbererror").html("");
                        $('#submit').removeAttr('disabled');
                    }
                }
            })
        });

        //By assad yaqoob
        $("form").submit(function() {
            let intel_phone_data = phone_input_intel.getSelectedCountryData();
            let intel_iso_phone_data = contact_iso_input_intel.getSelectedCountryData();

            //For flags
            $("#phonecode").val(intel_phone_data.dialCode);
            $("#isophonecode").val(intel_iso_phone_data.dialCode);

            //For country code
            $("#phoneflag").val(intel_phone_data.iso2);
            $("#isophoneflag").val(intel_iso_phone_data.iso2);
        });
    </script>

        <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.input-file').forEach(function(fileInput) {

                fileInput.addEventListener('change', function() {
                    const wrapper = fileInput.closest('.custom-file-input-tag');
                    if (!wrapper) return;

                    const fileText = wrapper.querySelector('.file-text');
                    const fileChosen = wrapper.querySelector('.file-chosen');

                    const fileName = fileInput.files.length ?
                        fileInput.files[0].name :
                        '';

                    if (fileName) {
                        fileText.style.display = 'none';
                        fileChosen.style.display = 'inline-block';
                        fileChosen.textContent = fileName;
                    }
                });

            });

        });
    </script>
@endsection
