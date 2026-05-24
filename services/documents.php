<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document section</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    .services-container {
      width: 100%;
    }

    .services-header {
      margin-bottom: 30px;
      border-bottom: 3px solid #6366F1;
      padding-bottom: 10px;
    }

    .services-header h2 {
      font-size: 32px;
      color: #1F2937;
      font-weight: 700;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 20px;
    }

    .service-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
      padding: 24px;
      transition: all 0.3s ease;
      border: 1px solid #E5E7EB;
    }

    .service-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .service-icon {
      font-size: 48px;
      color: #6366F1;
      margin-bottom: 16px;
    }

    .service-title {
      font-size: 20px;
      font-weight: 600;
      color: #1F2937;
      margin-bottom: 8px;
    }

    .service-description {
      color: #6B7280;
      font-size: 14px;
      line-height: 1.5;
      margin-bottom: 20px;
    }

    .service-button {
      background: linear-gradient(135deg, #4F46E5, #6366F1);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
      display: inline-block;
      width: 100%;
      text-align: center;
    }

    .service-button:hover {
      background: linear-gradient(135deg, #3730A3, #4F46E5);
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    @media (max-width: 768px) {
      .services-grid {
        grid-template-columns: 1fr;
      }

      .services-header h2 {
        font-size: 28px;
      }

      .service-card {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <div class="services-container">
    <div class="services-header">
      <h2>Available Services</h2>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-baby"></i>
        </div>
        <h3 class="service-title">Birth Certificate</h3>
        <p class="service-description">Apply for birth certificate registration for newborns. Required documents and online application process.</p>
        <a href="birth_certificate_form.php" class="service-button">Apply Now</a>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-heart"></i>
        </div>
        <h3 class="service-title">Marriage Certificate</h3>
        <p class="service-description">Register your marriage and obtain an official marriage certificate. Complete the application form online.</p>
        <a href="marriage_certificate_form.php" class="service-button">Apply Now</a>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-cross"></i>
        </div>
        <h3 class="service-title">Death Certificate</h3>
        <p class="service-description">Apply for death certificate registration. Submit required documents for official certification.</p>
        <a href="death_certificate_form.php" class="service-button">Apply Now</a>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-home"></i>
        </div>
        <h3 class="service-title">Residential Certificate</h3>
        <p class="service-description">Obtain residential certificate for property verification and address proof requirements.</p>
        <a href="residential_certificate_form.php" class="service-button">Apply Now</a>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-user-check"></i>
        </div>
        <h3 class="service-title">Senior Citizen Certificate</h3>
        <p class="service-description">Apply for senior citizen certificate for age verification and associated benefits.</p>
        <a href="seniar-citizen-certificate_form.php" class="service-button">Apply Now</a>
      </div>

      <div class="service-card">
        <div class="service-icon">
          <i class="fas fa-file-signature"></i>
        </div>
        <h3 class="service-title">No Objection Certificate</h3>
        <p class="service-description">Request no objection certificate for various administrative and legal purposes.</p>
        <a href="NoObjection-Certificate_form.php" class="service-button">Apply Now</a>
      </div>
    </div>
  </div>
</body>

</html>