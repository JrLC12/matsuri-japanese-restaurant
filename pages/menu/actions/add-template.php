<?php
if (!defined('WEB_ROOT')) {
    header('Location: ../../index.php');
    exit;
}

$errorMessage = (isset($_GET['error']) && $_GET['error'] != '') ? $_GET['error'] : (isset($_GET['success']) && $_GET['success'] != '' ? $_GET['success'] : '&nbsp;');
?>
<style>
    .cke_notification_warning {
        display: none !important
    }

    .add-container {
        width: 100%;
        max-width: 950px;
        background-color: transparent;
        padding: 20px;
    }

    .target,
    .details,
    .company,
    .location,
    .apply {
        background: #fafafa8c;
        border-radius: 10px;
        margin-bottom: 20px;
        padding: 20px;
    }

    .form-group {
        margin-bottom: 10px;
    }

    .form-group label {
        font-weight: 600;
        display: block;
        text-align: left;
        margin-bottom: 10px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        font-size: 14px;
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #6B7280;
        font-size: 13px;
    }

    .submit-btn {
        padding: 12px 24px;
        background-color: #111827;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    .submit-btn:hover {
        background-color: #1F2937;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    .row.form-group {
        display: flex;
        align-items: center;
    }

    .col-md-4 {
        display: flex;
        justify-content: center;
    }

    .col-md-8 {
        flex: 1;
    }

    .header-caption {
        font-size: 16px;
        color: #4B5563;
        font-weight: 500;
        line-height: 1.6;
    }
</style>

<div class="container bg-white">
    <div class="page-inner">
        <div class="container add-container">
            <div>
                <a class="back-link" href="javascript:history.back();" style="font-size: 16px;"><i
                        class="fas fa-chevron-left" style="font-size: 12px;"></i> Back to List</a>
            </div>
            <div class="header">
                <section class="py-5 bg-light text-center">
                    <div class="container">
                        <h2 class="header-title mb-3 fw-bold" style="font-size: 2.75rem;">
                            Welcome to Our Platform
                        </h2>
                        <p class="header-caption mx-auto" style="max-width: 700px; font-size: 1.125rem;">
                            Discover powerful tools and features designed to help you connect, manage, and grow. Whether
                            you're just getting started or already on your way, we're here to support your journey.
                        </p>
                    </div>
                </section>
            </div>
            <div class="template-form">
                <form action="process.php?action=add_job" method="POST" enctype="multipart/form-data" data-autosave>
                    <?php
                    if ($user_data['is_district_filter_access'] === 1) {
                        ?>

                        <div class="target">
                            <div class="row form-group">
                                <div class="col-md-4">
                                    <div class="section-title">Recipient</div>
                                </div>
                                <div class="col-md-8">
                                    <p class="small">Please specify the intended posting location and the target audience
                                        for this content..
                                    </p>
                                    <?php include "../../include/recipient.php"; ?>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                    ?>
                    <!-- Details Section -->
                    <div class="details">
                        <div class="row form-group">
                            <div class="col-md-4">
                                <div class="section-title">Job Details</div>
                            </div>
                            <div class="col-md-8">
                                <p class="small">Please provide the basic details of the job position you're posting.
                                </p>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="position">Position</label>
                                        <input type="text" id="position" placeholder="e.g. Senior Product Designer"
                                            name="position">
                                        <small>Specify a single job position. Avoid writing in full caps.</small>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="type">Job Type</label>
                                        <select id="type" name="job_type">
                                            <option>Full-time</option>
                                            <option>Part-time</option>
                                            <option>Contract</option>
                                            <option>Freelance</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="salary">Salary (optional)</label>
                                        <input type="text" id="salary" placeholder="₱20,000 - ₱30,000 PHP per month"
                                            name="salary">
                                        <small>Enter a salary range in PHP for this job position.</small>
                                    </div>
                                </div>

                                <!-- ✅ Description Field -->
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="description">Job Description</label>
                                        <textarea id="desc" name="job_description"></textarea>
                                        <small>Add a detailed description of the job, responsibilities, and
                                            expectations.</small>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Location Section -->
                    <div class="location">
                        <!-- Section Title (centered vertically) -->
                        <div class="row form-group">
                            <div class="col-md-4">
                                <div class="section-title">Location</div>
                            </div>
                            <div class="col-md-8">
                                <p class="small">Specify the location where the job is based or if it’s remote.</p>
                                <!-- Form Fields -->
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="address">Location</label>
                                        <input type="text" id="address"
                                            placeholder="e.g. 123 Main St, Barangay 123, Manila" name="location">
                                        <small>Enter the full address where the job is located (if applicable).</small>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="remote">Job Location</label>
                                        <select id="remote" name="remote">
                                            <option value="On-site">On-site (Philippines)</option>
                                            <option value="Remote">Remote</option>
                                        </select>
                                        <small>Choose whether the job is on-site or remote.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Company Section -->
                    <div class="company">
                        <!-- Section Title (centered vertically) -->
                        <div class="row form-group">
                            <div class="col-md-4">
                                <div class="section-title">Company Information</div>
                            </div>
                            <div class="col-md-8">
                                <p class="small">Fill in the company details that will be visible to applicants.</p>
                                <!-- Form Fields -->
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="company-name">Company Name</label>
                                        <input type="text" id="company-name" placeholder="e.g. LoremCompany"
                                            name="company_name">
                                        <small>Enter your company/organization name without suffixes (Inc., Ltd.,
                                            etc.).</small>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="about_company">About the Company</label>
                                        <textarea name="about_company" class="form-control" rows="6"></textarea>
                                        <small>Provide a detailed description of your company, including mission,
                                            values, culture, and what makes your team unique.</small>
                                    </div>
                                </div>


                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="company-email">Company Email</label>
                                        <input type="email" id="company-email"
                                            placeholder="e.g. contact@loremcompany.com" name="company_email">
                                        <small>This email is used to send your receipt and will remain private.</small>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label for="logo">Company Logo (optional)</label>
                                        <input type="file" id="logo" accept=".jpg,.jpeg,.png" name="company_logo">
                                        <small>Max. size: 2MB. Extensions: jpg | jpeg | png. Preferably square.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="button  d-flex justify-content-end">
                        <button type="submit" class="submit-btn">Post Job</button>
                        <input type="hidden" name="sys_code" value="<?php echo $syscode ?>">
                        <input type="hidden" name="district_code" value="<?php echo $district ?>">
                        <input type="hidden" name="created_by" value="<?php echo $user_data['user_id'] ?>">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>