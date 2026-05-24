<?php
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; font-size: 24px; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Registration & Records</div>
            <h1>Marriage Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_marriage</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Groom Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Groom Name</div>
                <div class='field-value'>$husband_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$husband_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$husband_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$husband_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$husband_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Bride Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Bride Name</div>
                <div class='field-value'>$wife_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$wife_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$wife_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$wife_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$wife_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Marriage Details</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Marriage</div>
                <div class='field-value'>$date_of_marriage</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place</div>
                <div class='field-value'>$place_of_marriage</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; font-size: 24px; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Registration & Records</div>
            <h1>Marriage Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_marriage</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Groom Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Groom Name</div>
                <div class='field-value'>$husband_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$husband_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$husband_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$husband_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$husband_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Bride Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Bride Name</div>
                <div class='field-value'>$wife_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$wife_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$wife_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$wife_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$wife_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Marriage Details</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Marriage</div>
                <div class='field-value'>$date_of_marriage</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place</div>
                <div class='field-value'>$place_of_marriage</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; font-size: 24px; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Registration & Records</div>
            <h1>Marriage Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_marriage</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Groom Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Groom Name</div>
                <div class='field-value'>$husband_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$husband_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$husband_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$husband_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$husband_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Bride Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Bride Name</div>
                <div class='field-value'>$wife_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$wife_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$wife_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$wife_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$wife_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Marriage Details</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Marriage</div>
                <div class='field-value'>$date_of_marriage</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place</div>
                <div class='field-value'>$place_of_marriage</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text { font-size: 12px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 5px; }
.cert-title-section .dept-text { font-size: 11px; margin-bottom: 8px; }
.cert-title-section h1 { font-size: 26px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

.cert-seal { width: 60px; height: 60px; text-align: center; font-size: 24px; border: 2px solid #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; }

.cert-meta { text-align: center; font-size: 11px; margin-bottom: 15px; padding: 10px 0; background: #f5f5f5; }

.section { margin-bottom: 20px; }

.section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; background: #0f172a; color: white; padding: 8px 12px; margin-bottom: 12px; border-radius: 3px; }

.field-row { display: table; width: 100%; margin-bottom: 10px; }

.field { display: table-cell; width: 50%; padding: 8px 12px; border-bottom: 1px solid #ddd; }

.field.full { width: 100%; }

.field-label { font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }

.field-value { font-size: 12px; color: #333; }

.footer-section { margin-top: 30px; border-top: 2px solid #000; padding-top: 20px; }

.signature-area { display: table; width: 100%; margin-top: 20px; }

.signature-block { display: table-cell; width: 33.33%; text-align: center; }

.signature-line { border-top: 1px solid #000; padding-top: 5px; font-size: 10px; margin-top: 40px; }

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Registration & Records</div>
            <h1>Marriage Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_marriage</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Groom Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Groom Name</div>
                <div class='field-value'>$husband_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$husband_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$husband_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$husband_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$husband_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Bride Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Bride Name</div>
                <div class='field-value'>$wife_name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Father Name</div>
                <div class='field-value'>$wife_father_name</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Village</div>
                <div class='field-value'>$wife_village</div>
            </div>
            <div class='field'>
                <div class='field-label'>Taluka</div>
                <div class='field-value'>$wife_tal</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>District</div>
                <div class='field-value'>$wife_dist</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Marriage Details</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Date of Marriage</div>
                <div class='field-value'>$date_of_marriage</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place</div>
                <div class='field-value'>$place_of_marriage</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Segoe UI', Arial, sans-serif; background: white; }

.certificate {
    border: 3px solid #000;
    padding: 30px;
    background: white;
}

.cert-header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 20px;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.gov-logo { width: 60px; height: 60px; text-align: center; font-size: 32px; }

.cert-title-section {
    flex: 1;
    text-align: center;
    padding: 0 20px;
}

.cert-title-section .govt-text {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
}

.cert-title-section .dept-text {
    font-size: 11px;
    margin-bottom: 8px;
}

.cert-title-section h1 {
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.cert-seal {
    width: 60px;
    height: 60px;
    text-align: center;
    font-size: 24px;
    border: 2px solid #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cert-meta {
    text-align: center;
    font-size: 11px;
    margin-bottom: 15px;
    padding: 10px 0;
    background: #f5f5f5;
}

.section {
    margin-bottom: 20px;
}

.section-title {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: #0f172a;
    color: white;
    padding: 8px 12px;
    margin-bottom: 12px;
    border-radius: 3px;
}

.field-row {
    display: table;
    width: 100%;
    margin-bottom: 10px;
}

.field {
    display: table-cell;
    width: 50%;
    padding: 8px 12px;
    border-bottom: 1px solid #ddd;
}

.field.full { width: 100%; }

.field-label {
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.field-value {
    font-size: 12px;
    color: #333;
}

.footer-section {
    margin-top: 30px;
    border-top: 2px solid #000;
    padding-top: 20px;
}

.signature-area {
    display: table;
    width: 100%;
    margin-top: 20px;
}

.signature-block {
    display: table-cell;
    width: 33.33%;
    text-align: center;
}

.signature-line {
    border-top: 1px solid #000;
    padding-top: 5px;
    font-size: 10px;
    margin-top: 40px;
}

.disclaimer { font-size: 9px; color: #666; text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-style: italic; }
</style>

<div class='certificate'>
    <div class='cert-header'>
        <div class='gov-logo'>🏛️</div>
        <div class='cert-title-section'>
            <div class='govt-text'>GOVERNMENT OF MAHARASHTRA</div>
            <div class='dept-text'>Department of Health & Family Welfare</div>
            <h1>Death Certificate</h1>
        </div>
        <div class='cert-seal'>📜</div>
    </div>

    <div class='cert-meta'>
        Token No: <strong>$token_no</strong> | Date: <strong>$date_of_death</strong>
    </div>

    <div class='section'>
        <div class='section-title'>Deceased Information</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Name</div>
                <div class='field-value'>$name</div>
            </div>
            <div class='field'>
                <div class='field-label'>Gender</div>
                <div class='field-value'>$gender</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Age</div>
                <div class='field-value'>$age</div>
            </div>
            <div class='field'>
                <div class='field-label'>Date of Death</div>
                <div class='field-value'>$date_of_death</div>
            </div>
        </div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Father/Husband Name</div>
                <div class='field-value'>$name_of_father</div>
            </div>
            <div class='field'>
                <div class='field-label'>Place of Death</div>
                <div class='field-value'>$place_of_death</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Address Information</div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Address at Time of Death</div>
                <div class='field-value'>$address_at_death</div>
            </div>
        </div>
        <div class='field-row full'>
            <div class='field full'>
                <div class='field-label'>Permanent Address</div>
                <div class='field-value'>$permanent_address</div>
            </div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Registration Details</div>
        <div class='field-row'>
            <div class='field'>
                <div class='field-label'>Registration No</div>
                <div class='field-value'>$registration_no</div>
            </div>
            <div class='field'>
                <div class='field-label'>Registration Date</div>
                <div class='field-value'>$date_of_registration</div>
            </div>
        </div>
    </div>

    <div class='footer-section'>
        <div class='signature-area'>
            <div class='signature-block'>
                <div class='signature-line'>Authorized Officer Signature</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Official Seal</div>
            </div>
            <div class='signature-block'>
                <div class='signature-line'>Date</div>
            </div>
        </div>
        <div class='disclaimer'>This is a computer-generated certificate issued by the Government Portal.</div>
    </div>
</div>
";<?php
 require '../database/db.php';
 require_once __DIR__ . '/include/vendor/autoload.php'; // Load mPDF Library
// Fetch pending marriage requests

if($_GET['key']=='Marriage Pendings'){
$sql = "SELECT * FROM marriage_certificates WHERE status='pending'";
$result = mysqli_query($conn, $sql);
if (isset($_POST['approved']) && isset($_POST['token_no'])) {
    $token_no=$_POST['token_no'];
    $user_id=$_POST['user_id'];
    $sql = "UPDATE marriage_certificates SET status='approved' WHERE token_no='$token_no'";
    $updateResult = mysqli_query($conn, $sql);
    
    if ($updateResult) {
        
        // $ = mysqli_real_escape_string($conn, $_POST['sr']);
        
        
        // Fetch Data from Database
        $sql = "SELECT * FROM marriage_certificates WHERE status='approved' && user_id='$user_id' && token_no = '$token_no'";
        $result = mysqli_query($conn, $sql);
        
        // Assign Data to Variables
        $row = mysqli_fetch_assoc($result);
        $husband_name = $row['husband_name'];
        $husband_father_name = $row['husband_father_name'];
        $husband_village = $row['husband_village'];
        $husband_tal = $row['husband_tal'];
        $husband_dist = $row['husband_dist'];

        $wife_name = $row['wife_name'];
        $wife_father_name = $row['wife_father_name'];
        $wife_village = $row['wife_village'];
        $wife_tal = $row['wife_tal'];
        $wife_dist = $row['wife_dist'];

        $solemnized_date = $row['solemnized_date'];
        $registered_date = $row['registered_date'];
        $serial_no = $row['sr'];
        $place = $row['place'];
        date_default_timezone_set('Asia/Kolkata');
        $issue_date = date('Y-m-d H:i:s');;

        $husband_image = $row['husband_image'];
        $wife_image = $row['wife_image'];
        $qr_code = $row['qr_code'];

        $status = $row['status'];
        $token_no=$row['token_no'];
        if ($status == 'approved') {
            $mpdf = new \Mpdf\Mpdf();

            $html = "
<!-- Wrapper Div for Full Page Border -->
<div style='font-family:arial, sans-serif; padding: 30px; border: 3px solid black; max-width: 800px; margin: auto;'>

    <!-- Table for Image Alignment with Passport-Size Photos -->
 <table style='width: 100%; border-collapse: collapse;'>
    <tr>
        <!-- Husband Photo -->
      <td style='width: 120px; text-align: center; vertical-align: middle;'>
    <div style='width: 100px; height: 120px; border: 1px solid black; padding: 0; display: flex; justify-content: center; align-items: center;'>
        <img src='$husband_image' alt='Husband Photo' style='width: 100px; height: 120px; object-fit: cover; display: block; border: 1px solid black;'>
    </div>
</td>

        <!-- Centered Title -->
        <td style='width: 60%; text-align: center; vertical-align: middle;'>
            <img src='C:/xampp/htdocs/smartgram-portal/certificate/assets/ashok.jpeg' alt='logo' style='width: 70px; height: 70px;'>
            <h2 style='margin: 5px; font-family: freeserif; color:#FF2156; font-size: 32px;'>महाराष्ट्र शासन</h2>
            <h3 style='margin: 5px; color:#FF2156; font-size: 19px; font-family:arial, sans-serif;'>GOVERNMENT OF MAHARASHTRA</h3>
            <p style='margin: 5px 0px; font-family: freeserif; color:#FF2156; font-size: 16px;'>नमुना इ <br> Form E</p>
            <p style='color:#FF2156; font-size: 20px; font-weight: bold; font-family:freeserif;'>विवाह नोंदणी प्रमाणपत्र</p>
            <p style='color:#FF2156; font-size: 16px; font-weight: bold; font-family:arial, sans-serif;'>Certificate of Registration of Marriage</p>
            <p style='color:#FF2156; font-size: 14px; font-weight: bold; font-family:freeserif;'>(पहा कलम ६ (१) आणि नियम ५) See Section 6 (1) and Rule</p>
        </td>

        <!-- Wife Photo -->
     <td style='width: 120px; text-align: center; vertical-align: middle;'>
    <div style='width: 100px; height: 120px; border: 1px solid black; padding: 0; display: flex; justify-content: center; align-items: center;'>
        <img src='$wife_image' alt='Husband Photo' style='width: 100px; height: 120px; object-fit: cover; display: block; border: 1px solid black;'>
    </div>
</td>


    </tr>
</table>

<hr style='height:2px; color:black;'>


<p style='text-align:center; font-size:20px; color:red; font-family:freeserif; margin-top:-8px;'><strong>प्रमाणित करण्यात येते की, <br>Certificate that Marriage Between</strong></p>

    <!-- Husband`s Details with Underlined Name -->
    <div style='margin-top: 0px;'>
        
         <table style='width: 100%; margin-top: 10px;'>
    <tr>
        <td style='width: 180px; font-size:18px; font-family:freeserif;'><strong>Husband`s Name: <br> वराचे नाव</strong></td>
        <td style='border-bottom: 2px solid black; width: 100%; font-family:freeserif; font-size:22px; margin vertical-align:top; text-transform: uppercase;'>$husband_name</td>
    </tr>
</table>

         <table style='width: 100%; margin-top: 15px;'>
    <tr>
       <td style='width: 110px; font-size:16px; font-family:freeserif;'><strong>Residing At: <br>राहणार</strong></td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$husband_village </td>
        <td style='width: 55px; font-size:18px'> &nbsp;Tal. : </td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$husband_tal</td>
        <td style='width: 65px; font-size:18px'> &nbsp;Dist. : </td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$husband_dist</td>
    </tr>
</table>

              <table style='width: 100%; margin-top: 15px;'>
    <tr>
        <td style='width: 160px; font-size:18px;font-family:freeserif;'><strong>Fathers`s Name: <br>वडिलांचे नाव</strong></td>
        <td style='border-bottom: 2px solid black; width: 100%; font-family:freeserif; font-size:22px; padding:0 0 0 20px; text-transform: uppercase;'>$husband_father_name</td>
    </tr>
</table>
    </div>

      <div style='margin-top: 10px;'>
        
         <table style='width: 100%; margin-top: 0px;'>
    <tr>
        <td style='width: 130px; font-size:18px; font-family:freeserif;'><strong>Wife`s Name: <br> वधूचे नाव</strong></td>
        <td style='border-bottom: 2px solid black; width: 100%; font-family:freeserif; font-size:22px; padding:0 0 0 20px; text-transform: uppercase;'>$wife_name</td>
    </tr>
</table>

         <table style='width: 100%; margin-top: 15px;'>
    <tr>
        <td style='width: 110px; font-size:16px; font-family:freeserif;'><strong>Residing At: <br>राहणार</strong></td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$wife_village </td>
        <td style='width: 55px; font-size:18px'> &nbsp;Tal. : </td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$wife_tal</td>
        <td style='width: 65px; font-size:18px'> &nbsp;Dist. : </td>
        <td style='border-bottom: 1px solid black; width: 20%; font-family:freeserif; font-size:18px; padding:0 0 0 5px; text-transform: uppercase;'>$wife_dist</td>
    </tr>
</table>

              <table style='width: 100%; margin-top: 15px;'>
    <tr>
        <td style='width: 160px; font-size:18px;font-family:freeserif;'><strong>Fathers`s Name: <br>वडिलांचे नाव</strong></td>
        <td style='border-bottom: 2px solid black; width: 100%; font-family:freeserif; font-size:22px; padding:0 0 0 20px;text-transform: uppercase;'>$wife_father_name</td>
    </tr>
</table>
    </div>

 
     <table style='width: 100%; margin-top: 15px;'>
    <tr>
        <td style='text-align: left; line-height:30px;'>Solemnized on $solemnized_date at (place) is registered by me on <br> $registered_date  at Serial No. $serial_no Of Volume 1 Of Register of Marriages maintained</td>
        <td style='text-align: center;'>
            <img src='C:/xampp/htdocs/smartgram-portal/certificate/assets/qr.jpeg' alt='Seal' style='width: 120px;'>
        </td>
       
    </tr>
</table>
        <p style='font-size:13px;'>Under the Maharashtra Regulation of Marriage Bureaus and Registration of Marriages ACT 1998.</p>

      <table style='width: 100%; margin-top: 15px;'>
    <tr>
        <td style='text-align: left; line-height:30px;'>Place: $place <br>Date: '$issue_date' </td>
        <td style='text-align: center;'>
            <img src='C:/xampp/htdocs/smartgram-portal/certificate/assets/stamp.jpg' alt='Seal' style='width: 100px;'>
        </td>
        <td style='text-align: right; vertical-align: bottom;'>
            <img src='C:/xampp/htdocs/smartgram-portal/certificate/assets/sign.jpg' alt='Signature' style='width: 100px; padding-right:30px'> <br>
            Registrar of Marriages
        </td>
    </tr>
</table>

</div>";

            $mpdf->WriteHTML($html);
            
            // Create safe directory path for PDF storage
            $pdfDir = __DIR__ . DIRECTORY_SEPARATOR . 'genrated_certificates' . DIRECTORY_SEPARATOR . 'marriage_certificates';
            if (!is_dir($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            
            $pdfFileName = $pdfDir . DIRECTORY_SEPARATOR . 'marriage_certificate_' . $token_no . '.pdf';
            $mpdf->Output($pdfFileName, 'F');
            
            // Store relative path in database for retrieval
            $relativePath = '/smartgram-portal/certificate/genrated_certificates/marriage_certificates/marriage_certificate_' . $token_no . '.pdf';
            $updateQuery = "UPDATE document_requests SET pdf_file_path='$relativePath' , status='approved' WHERE user_id='$user_id' AND token_no='$token_no'";
            mysqli_query($conn, $updateQuery);

            $updateQuery = "UPDATE marriage_certificates 
                SET issue_date = '$issue_date', status = 'approved' ,pdf_file_path='$relativePath'";
            mysqli_query($conn, $updateQuery);

            echo "<script>
    window.location.href = 'admin.php?key=Marriage+Pendings'; // Redirects to another page
</script>
";
        }
    }
}
}

        if (isset($_POST['reject']) && isset($_POST['token_no'])) {
            $token_no = $_POST['token_no'];
            $sql = "UPDATE marriage_certificates SET status='rejected' WHERE token_no='$token_no'";
            $updateResult = mysqli_query($conn, $sql);

            $sql = "UPDATE document_requests SET status='rejected' WHERE token_no='$token_no'";
            $updateResult = mysqli_query($conn, $sql);
            echo "<script>
            window.location.href = 'admin.php?key=Marriage+Pendings'; 
        </script>";
        }




?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        /* body {
            display: flex;
            height: 100vh;
        } */

        .marriage-content {
            /* padding:0 20px; */
            margin:0 auto;
            width: 90%;
            height: 85%;
            overflow-y: scroll;
            border-bottom: 1px solid black;
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 8px 16px;
            border: 1px solid #ddd;
            background: #f8f9fa;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s;
            font-size: 14px;
        }

        .tab-btn.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .tab-btn:hover {
            background: #e9ecef;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #f59e0b;
        }

        .status-badge.approved {
            background: #d1fae5;
            color: #22c55e;
        }

        .status-badge.rejected {
            background: #fee2e2;
            color: #ef4444;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th, .table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #dee2e6;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        .btn-sm {
            padding: 4px 8px;
            font-size: 12px;
        }

        input[type='button']{
            padding: 5px 26px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <!-- Main Content -->
    <?php
    if(strpos($_GET['key'], 'Marriage') === 0){
        $sql = "SELECT * FROM marriage_certificates ORDER BY sr DESC";
        $result = mysqli_query($conn, $sql);
        echo "
        <div class='marriage-content'>
        <div class='filter-tabs'>
            <button class='tab-btn active' onclick='filterTable(\"all\")'>All</button>
            <button class='tab-btn' onclick='filterTable(\"pending\")'>Pending</button>
            <button class='tab-btn' onclick='filterTable(\"approved\")'>Approved</button>
            <button class='tab-btn' onclick='filterTable(\"rejected\")'>Rejected</button>
        </div>
        <table class='table table-bordered text-center' id='marriage-table'>
        <tr class='table-dark'>
            <th>Sr</th>
            <th>Husband</th>
            <th>Wife</th>
            <th>Requested Date</th>
            <th>Token No</th>
            <th>Status</th>
            <th>Action</th>
        </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $status = $row['status'];
            $statusBadge = '';
            if($status == 'pending') $statusBadge = '<span class="status-badge pending">Pending</span>';
            elseif($status == 'approved') $statusBadge = '<span class="status-badge approved">Approved</span>';
            elseif($status == 'rejected') $statusBadge = '<span class="status-badge rejected">Rejected</span>';

            $action = '';
            if($status == 'pending'){
                $action = "<a href='../view_application.php?token_no={$row['token_no']}' class='btn btn-primary btn-sm'>Review</a>";
            } elseif($status == 'approved'){
                $pdf_url = "http://localhost" . str_replace("C:/xampp/htdocs", "", $row['pdf_file_path']);
                $action = "<a href='$pdf_url' class='btn btn-primary btn-sm' target='_blank'>View Certificate</a>";
            } else {
                $action = "<span class='text-muted'>Rejected</span>";
            }

            echo "
            <tr data-status='$status'>
                <td>{$row['sr']}</td>
                <td>{$row['husband_name']}</td>
                <td>{$row['wife_name']}</td>
                <td>{$row['requested_date']}</td>
                <td>{$row['token_no']}</td>
                <td>$statusBadge</td>
                <td>$action</td>
            </tr>";
        }

        echo "</table></div>";
    }
    ?>
       
<script>
    function filterTable(status) {
        const rows = document.querySelectorAll('#marriage-table tr[data-status]');
        const tabs = document.querySelectorAll('.tab-btn');
        
        // Update active tab
        tabs.forEach(tab => tab.classList.remove('active'));
        event.target.classList.add('active');
        
        // Filter rows
        rows.forEach(row => {
            if(status === 'all' || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
</body>

</html>