<?php
require_once 'includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GramPanchayat Lon Pirache</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<style>
  
  /* universal selector which is used for set common propertiese to all elements */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* used for set propertiese for body */
body {
  overflow-x: hidden;
  width: 100%;
  background-color: #F9FAFB;
  position: relative;
  margin: 0;
  padding: 0;
}
.main-container {
  width: 100%;
  min-height: 100vh;
  position: relative;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
}

.content-wrapper {
  max-width: 1200px;
  margin: 0 auto;
}

.stats-section {
  width: 100%;
  background-color: #F9FAFB;
  padding: 80px 40px;
  margin-bottom: 80px;
}

.stats-wrapper {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  justify-content: space-around;
  align-items: stretch;
  gap: 40px;
  padding: 0;
}

.stat-item {
  text-align: center;
  flex: 1;
  max-width: 320px;
  padding: 30px 20px;
  transition: all 0.3s ease;
  border-radius: 16px;
  background-color: #FFFFFF;
  box-shadow: 0 2px 12px rgba(15, 23, 42, 0.08);
}

.stat-item:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
  background-color: #FFFFFF;
}

.stat-icon-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 20px;
}

.stat-item i {
  font-size: 3rem;
  color: #6366F1;
  transition: all 0.3s ease;
  display: inline-block;
}

.stat-item:hover i {
  color: #4F46E5;
  transform: scale(1.05) translateY(-2px);
}

.stat-item h3 {
  font-size: 2.8rem;
  margin: 15px 0 10px 0;
  font-weight: 700;
  color: #111827;
  font-family: 'Poppins', sans-serif;
  letter-spacing: -0.5px;
}

.stat-item p {
  font-size: 1.05rem;
  color: #6B7280;
  font-weight: 500;
  font-family: 'Poppins', sans-serif;
  letter-spacing: 0.3px;
  text-transform: capitalize;
}

@media (max-width: 768px) {
  .stats-wrapper {
    flex-direction: column;
    gap: 20px;
    padding: 20px 0;
  }
  
  .stat-item {
    max-width: 100%;
  }

  .video-gallary {
    padding: 40px 20px;
  }

  .video-container {
    width: 100%;
    margin: 20px 0;
  }

  .video-title {
    font-size: 16px;
    margin-bottom: 12px;
  }
}

/* Show dropdown on click */
.show {
  display: block;
}
/*-------------- hero section css starts here ----------------*/
.hero-section {
  width: 100%;
  min-height: 100vh;
  padding-top: 90px; /* space for navbar */
  margin-top: 0; /* remove negative margin */
  background: linear-gradient(135deg, #3b82f6 0%, #6366f1 45%, #7c3aed 100%);
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
}

.hero-background {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.hero-shape {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.1);
  animation: float 6s ease-in-out infinite;
}

.hero-shape.shape-1 {
  width: 300px;
  height: 300px;
  top: 10%;
  right: 10%;
  animation-delay: 0s;
}

.hero-shape.shape-2 {
  width: 200px;
  height: 200px;
  top: 60%;
  left: 10%;
  animation-delay: 2s;
}

.hero-shape.shape-3 {
  width: 150px;
  height: 150px;
  bottom: 20%;
  right: 20%;
  animation-delay: 4s;
}

@keyframes float {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(180deg);
  }
}

.hero-container {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 0 40px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  position: relative;
  z-index: 2;
}

.hero-content {
  color: #FFFFFF;
  animation: fadeInLeft 1.5s ease-out;
  position: relative;
  z-index: 3;
}

.hero-title {
  font-size: 48px;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 24px;
  font-family: 'Poppins', sans-serif;
  color: #FFFFFF;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.hero-subtitle {
  font-size: 20px;
  line-height: 1.6;
  margin-bottom: 40px;
  color: rgba(255, 255, 255, 0.95);
  font-weight: 400;
  max-width: 500px;
  text-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
}

.hero-buttons {
  display: flex;
  gap: 20px;
  align-items: center;
}

.hero-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 16px 32px;
  font-size: 16px;
  font-weight: 600;
  text-decoration: none;
  border-radius: 8px;
  transition: all 0.3s ease;
  font-family: 'Poppins', sans-serif;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  position: relative;
  overflow: hidden;
}

.hero-btn i {
  font-size: 18px;
}

.primary-btn {
  background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
  color: #FFFFFF;
  border: 2px solid transparent;
  box-shadow: 0 6px 18px rgba(99, 102, 241, 0.22);
}

.primary-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(99, 102, 241, 0.28);
  background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
}

.secondary-btn {
  background-color: transparent;
  color: #FFFFFF;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

.secondary-btn:hover {
  background-color: rgba(255, 255, 255, 0.1);
  border-color: #FFFFFF;
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
}

.hero-visual {
  display: flex;
  justify-content: center;
  align-items: center;
  animation: fadeInRight 1.5s ease-out;
}

.hero-illustration {
  position: relative;
  width: 100%;
  max-width: 450px;
  height: 400px;
}

.illustration-placeholder {
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.illustration-icon {
  font-size: 80px;
  color: rgba(255, 255, 255, 0.8);
  margin-bottom: 20px;
  animation: pulse 3s ease-in-out infinite;
}

.illustration-elements {
  position: absolute;
  width: 100%;
  height: 100%;
}

.element-1, .element-2, .element-3 {
  position: absolute;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.1);
  animation: floatElements 8s ease-in-out infinite;
}

.element-1 {
  width: 60px;
  height: 60px;
  top: 20%;
  left: 20%;
  animation-delay: 0s;
}

.element-2 {
  width: 40px;
  height: 40px;
  top: 60%;
  right: 25%;
  animation-delay: 3s;
}

.element-3 {
  width: 30px;
  height: 30px;
  bottom: 25%;
  left: 30%;
  animation-delay: 6s;
}

@keyframes floatElements {
  0%, 100% {
    transform: translateY(0px) scale(1);
    opacity: 0.3;
  }
  50% {
    transform: translateY(-30px) scale(1.1);
    opacity: 0.6;
  }
}

@keyframes fadeInLeft {
  from {
    opacity: 0;
    transform: translateX(-50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeInRight {
  from {
    opacity: 0;
    transform: translateX(50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes pulse {
  0%, 100% {
    transform: scale(1);
    opacity: 0.8;
  }
  50% {
    transform: scale(1.05);
    opacity: 1;
  }
}

@media (max-width: 1024px) {
  .hero-container {
    gap: 40px;
    padding: 0 30px;
  }

  .hero-title {
    font-size: 42px;
  }

  .hero-subtitle {
    font-size: 18px;
  }
}

@media (max-width: 768px) {
  .hero-section {
    min-height: auto;
    padding-top: 90px;
    padding-bottom: 60px;
  }

  .hero-container {
    grid-template-columns: 1fr;
    gap: 50px;
    text-align: center;
    padding: 0 20px;
  }

  .hero-title {
    font-size: 36px;
  }

  .hero-subtitle {
    font-size: 16px;
    max-width: 100%;
  }

  .hero-buttons {
    justify-content: center;
    flex-wrap: wrap;
  }

  .hero-btn {
    padding: 14px 24px;
    font-size: 14px;
  }

  .hero-illustration {
    height: 300px;
    max-width: 350px;
  }

  .illustration-icon {
    font-size: 60px;
  }

  .hero-shape.shape-1 {
    width: 200px;
    height: 200px;
  }

  .hero-shape.shape-2 {
    width: 150px;
    height: 150px;
  }

  .hero-shape.shape-3 {
    width: 100px;
    height: 100px;
  }
}
/*-------------- hero section css ends here ----------------*/
.slog {
  padding: 25px 0 0 0;
  font-size: 16px;
  font-weight: 400;
  font-style: italic;
}
/* used for set navbar propertiese like width and other propertiese */

.office-heading {
  text-align: center;
  margin-bottom: 20px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

.office-heading :hover {
  color: #6366F1;
}
.colored-line {
  width: 100px;
  height: 5px;
  display: flex;
  justify-content: center;
  margin: 0 auto;
}

.colored-line .left {
  width: 50%;
  background-color: #6366F1;
}
.colored-line .right {
  width: 50%;
  background-color: #E5E7EB;
}
#office-heading {
  font-family: Lora, "Lora Fallback";
  font-size: 28px;
  letter-spacing: 0.03em;
  text-align: center;
  line-height: 52px;
  font-weight: 300;
}

.smart-village-office {
  background-color: #FFFFFF;
  padding: 80px 40px;
  width: 100%;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.smart-village-office:hover {
  box-shadow: 0 18px 48px rgba(15, 23, 42, 0.1);
  transform: translateY(-5px);
}
.smart-village-content {
  width: 90%;
  display: block;
  position: relative;
  margin: 0 auto;
  text-align: center;
}

.office-para-full {
  width: 100%;
  max-width: 800px;
  font-size: 18px;
  line-height: 1.8;
  font-weight: 400;
  position: relative;
  letter-spacing: 0.2px;
  text-align: justify;
  margin: 0 auto;
  color: #111827;
  padding: 20px 0;
}

.village-history {
  background-color: #FFFFFF;
  padding: 80px 40px;
  width: 100%;
  overflow: hidden;
  position: relative;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.village-history:hover {
  box-shadow: 0 18px 48px rgba(15, 23, 42, 0.1);
  transform: translateY(-5px);
}
.history-heading h2 {
  text-align: center;
  margin-top: 0px;
  padding: 20px 0 0px 0;
}

.history-heading {
  text-align: center;
  margin-bottom: 20px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
  padding-top: 0;
}
.history-heading h2 .about-head1 {
  margin:0 auto;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
}
.history-heading :hover {
  color: #6366F1;
}
/* .history-heading .about-head1 {
  background-color: white;
  border: 2px solid black;
  border-right: none;
  padding: 8px 2px 8px 20px;
  color: orange;
}

.history-heading .about-head2 {
  background-color: orange;
  color: white;
  border: 2px solid black;
  border-left: none;
  padding: 8px 20px;
} */

.history-content {
  width: 90%;
  background-color:rgba(255, 255, 255, 0);
  display: block;
  position: relative;
  margin: auto;
  text-align: center;
}

.history-text-content-full {
  width: 100%;
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
  font-size: 16px;
  font-weight: 400;
  letter-spacing: 0.5px;
  text-align: justify;
  color: rgba(0, 0, 0, 1);
  font-family: proximaNovaFont, "proximaNovaFont Fallback";
}

.history-para {
  font-size: 18px;
  line-height: 1.6;
  font-family: 'Poppins', sans-serif;
  font-weight: 400;
  margin-bottom: 15px;
}
/*-------------- gallary css start here ----------------*/

.container h2 {
  text-align: center;
  margin: 0 auto;
  text-align: center;
}

.container h2 .gallary-head {
  margin: 0px;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
}

.gallary-head-div:hover {
  color: #6366F1;
}
.container {
  width: 80%;
  margin: auto;
  height: 90%;
  position: relative;
  overflow: hidden;
  border-radius: 20px;
}

/*-------------- key benefits css starts here ----------------*/
.key-benefits {
  background-color: #FFFFFF;
  width: 100%;
  min-height: 100vh;
  padding: 80px 40px;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.key-benefits:hover {
  box-shadow: 0 18px 48px rgba(15, 23, 42, 0.1);
  transform: translateY(-5px);
}

.benefits-head {
  text-align: center;
  margin-bottom: 20px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

.benefits-head h2 .benefits-title {
  margin: 0px auto;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 0;
}

.benefit-card {
  background-color: #FFFFFF;
  border-radius: 16px;
  padding: 32px 28px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border: 1px solid #E5E7EB;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.benefit-card:nth-child(4n+1) {
  background-color: #EFF6FF;
}

.benefit-card:nth-child(4n+2) {
  background-color: #ECFDF5;
}

.benefit-card:nth-child(4n+3) {
  background-color: #FFF7ED;
}

.benefit-card:nth-child(4n+4) {
  background-color: #F5F3FF;
}

.benefit-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #6366F1, #8B5CF6);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.benefit-card:hover {
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12), 0 6px 12px rgba(0, 0, 0, 0.08);
  transform: translateY(-8px);
  border-color: #D1D5DB;
}

.benefit-card:hover::before {
  opacity: 1;
}

.benefit-icon {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 24px;
  position: relative;
}

.benefit-card i {
  font-size: 3rem;
  color: #6366F1;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  z-index: 1;
  display: block;
  margin: 0 auto;
}

.benefit-card:hover i {
  color: #4F46E5;
  transform: scale(1.05) translateY(-2px);
}
}

.benefit-title {
  font-size: 22px;
  font-weight: 700;
  color: #111827;
  margin-bottom: 16px;
  font-family: 'Poppins', sans-serif;
  line-height: 1.3;
}

.benefit-content p {
  font-size: 15px;
  line-height: 1.6;
  color: #6B7280;
  margin: 0;
  font-weight: 400;
  padding: 0 8px;
  text-align: center;
}

@media (max-width: 768px) {
  .key-benefits {
    padding: 60px 20px;
  }

  .benefits-head h2,
  .benefits-head h2 .benefits-title {
    font-size: 32px;
  }

  .benefits-grid {
    grid-template-columns: 1fr;
    gap: 20px;
    padding: 30px 0;
  }

  .benefit-card {
    padding: 24px 20px;
  }

  .benefit-card i {
    font-size: 2.5rem;
  }

  .benefit-title {
    font-size: 20px;
  }
}
/*-------------- key benefits css ends here ----------------*/

/*-------------- gallary css ends here ----------------*/

/*-------------- system modules css starts here ----------------*/
.system-modules {
  background-color: #FFFFFF;
  width: 100%;
  padding: 80px 40px;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.system-modules:hover {
  box-shadow: 0 18px 48px rgba(15, 23, 42, 0.1);
  transform: translateY(-5px);
}

.modules-head h2 {
  text-align: center;
  margin: 0 auto;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
  margin-bottom: 20px;
}

.modules-head h2 .about-head1 {
  margin: 0px auto;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
}

.modules-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
  padding: 40px 0;
}

.module-card {
  background-color: #FFFFFF;
  border-radius: 16px;
  padding: 30px 24px;
  box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
  text-align: center;
  border: 1px solid #F3F4F6;
}

.module-card:hover {
  box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
  transform: translateY(-6px);
  border-color: #6366F1;
}

.module-icon {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 20px;
}

.module-card i {
  font-size: 3rem;
  color: #6366F1;
  transition: all 0.3s ease;
}

.module-card:hover i {
  color: #4F46E5;
  transform: scale(1.1);
}

.module-title {
  font-size: 22px;
  font-weight: 700;
  color: #111827;
  margin-bottom: 12px;
  font-family: 'Poppins', sans-serif;
}

.module-content p {
  font-size: 15px;
  line-height: 1.6;
  color: #6B7280;
  font-weight: 400;
  margin: 0;
}

@media (max-width: 768px) {
  .system-modules {
    padding: 60px 20px;
  }

  .modules-head h2,
  .modules-head h2 .about-head1 {
    font-size: 32px;
  }

  .modules-grid {
    grid-template-columns: 1fr;
    gap: 20px;
    padding: 30px 0;
  }

  .module-card {
    padding: 24px 20px;
  }

  .module-card i {
    font-size: 2.5rem;
  }

  .module-title {
    font-size: 20px;
  }

  .smart-village-content {
    width: 95%;
  }

  .office-para-full {
    padding: 15px 0;
    font-size: 16px;
  }

  .history-content {
    width: 95%;
  }

  .history-text-content-full {
    padding: 15px;
    font-size: 15px;
  }
}
/*-------------- system modules css ends here ----------------*/
/*-------------- how it works css starts here ----------------*/
.how-it-works {
  width: 100%;
  background-color: #FFFFFF;
  padding: 80px 40px;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.how-it-works:hover {
  box-shadow: 0 18px 48px rgba(15, 23, 42, 0.1);
  transform: translateY(-5px);
}

.works-head {
  text-align: center;
  margin-bottom: 20px;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

.works-head h2 .gallary-head1 {
  margin: 0px auto;
  font-family: 'Poppins', sans-serif;
  font-size: 40px;
  letter-spacing: 0.03em;
  line-height: 1.3;
  font-weight: 600;
  text-transform: capitalize;
  text-align: center;
}

.steps-container {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 20px;
  padding: 40px 0;
  max-width: 1200px;
  margin: 0 auto;
}

.step {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  background-color: #FFFFFF;
  border-radius: 16px;
  padding: 32px 24px;
  min-height: 220px;
  width: 240px;
  position: relative;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border: 1px solid #E5E7EB;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
  overflow: hidden;
}

.step:nth-child(4n+1) {
  background-color: #EFF6FF;
}

.step:nth-child(4n+2) {
  background-color: #ECFDF5;
}

.step:nth-child(4n+3) {
  background-color: #FFF7ED;
}

.step:nth-child(4n+4) {
  background-color: #F5F3FF;
}

.step::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #6366F1, #8B5CF6);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.step:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12), 0 6px 12px rgba(0, 0, 0, 0.08);
  border-color: #D1D5DB;
}

.step:hover::before {
  opacity: 1;
}

.step-icon {
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, #6366F1, #4F46E5);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
}

.step:hover .step-icon {
  background: linear-gradient(135deg, #4F46E5, #3730A3);
  transform: scale(1.05) translateY(-2px);
  box-shadow: 0 6px 16px rgba(99, 102, 241, 0.3);
}

.step-icon i {
  font-size: 1.5rem;
  color: #FFFFFF;
}

.step-number {
  position: absolute;
  top: -10px;
  right: -10px;
  width: 30px;
  height: 30px;
  background-color: #10B981;
  color: #FFFFFF;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
  border: 3px solid #FFFFFF;
  box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
}

.step-title {
  font-size: 18px;
  font-weight: 700;
  color: #111827;
  margin-bottom: 16px;
  font-family: 'Poppins', sans-serif;
  line-height: 1.3;
}

.step-description {
  font-size: 14px;
  line-height: 1.6;
  color: #6B7280;
  margin: 0;
  font-weight: 400;
  padding: 0 8px;
  text-align: center;
}

.step-arrow {
  color: #9CA3AF;
  font-size: 20px;
  margin: 0 10px;
  transition: all 0.3s ease;
}

.step-arrow i {
  transition: all 0.3s ease;
}

@media (max-width: 1024px) {
  .steps-container {
    gap: 15px;
  }

  .step {
    width: 200px;
    padding: 25px 15px;
  }
}

@media (max-width: 768px) {
  .how-it-works {
    padding: 60px 20px;
  }

  .works-head h2,
  .works-head h2 .gallary-head1 {
    font-size: 32px;
  }

  .steps-container {
    flex-direction: column;
    gap: 30px;
    padding: 30px 0;
  }

  .step-arrow {
    transform: rotate(90deg);
    margin: 10px 0;
  }

  .step {
    width: 100%;
    max-width: 300px;
    padding: 25px 20px;
  }

  .step-icon {
    width: 40px;
    height: 40px;
  }

  .step-icon i {
    font-size: 1.25rem;
  }
}
/*-------------- how it works css ends here ----------------*/
/* Services.html Styling from here */

.revenue-container {
  width: 100%;
  height: 100vh;
  background-color: whitesmoke;
  position: relative;
  top: 75px;
  display: flex;
  justify-content: space-between;
  margin-bottom: 80px;
}

.profile-section {
  width: 20%;
  height: 98%;
  background-color: #0000008e;
}

.profile {
  width: 100%;
}
.profile-s1 {
  height: 120px;
  border-bottom: 2px solid white;
  padding: 20px;
}

.profile-s1 h2 {
  text-align: center;
  margin-top: 30px;
}
.profile-s1 h2 a {
  color: white;
  text-decoration: none;
}

.profile-option {
  margin-top: 20px;
}

.profile-option h3 {
  margin-top: 15px;
  margin-left: 20px;
}

.profile-option h3 a {
  text-decoration: none;
  color: white;
}
.documents-section {
  width: 77%;
  height: 98%;
  background-color: white;
  margin: 0 auto;
}

.document-heading {
  border-bottom: 3px solid #6366F1;
}
.documents-section h2 {
  text-align: left;
  margin-top: 20px;
  font-size: 30px;
  padding: 20px 0 20px 100px;
  color: #111827;
}

.documents {
  width: 100%;
  height: auto;
  /* display: flex;
  justify-content: space-between;
  align-items: center; */
}

.documents1 {
  display: flex;
  justify-content: center;
}

.documents2 {
  display: flex;
  justify-content: center;
}

.documents3 {
  display: flex;
  justify-content: center;
}
.certificates {
  width: 400px;
  height: 50px;
  border: 1px solid rgba(0, 0, 0, 0.356);
  margin: 30px 20px 30px;
  text-align: center;
  padding: 15px;
}

.certificates a {
  color: #111827;
  text-decoration: none;
  font-size: 17px;
}

.certificates:hover {
  background-color: #6366F1;
  color: white;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translate(-50%, -50%) translateY(20px);
  }
  to {
    opacity: 1;
    transform: translate(-50%, -50%) translateY(0);
  }
}

/* Scroll animations */
.fade-in {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.fade-in.animate {
  opacity: 1;
  transform: translateY(0);
}

.slide-up {
  opacity: 0;
  transform: translateY(50px);
  transition: opacity 0.8s ease, transform 0.8s ease;
}

.slide-up.animate {
  opacity: 1;
  transform: translateY(0);
}

/* ===== SERVICES SECTION FINAL FIX ===== */
/* 
.services-section {
  padding: 80px 20px;
  background: #F9FAFB;
}

.services-container {
  max-width: 1200px;
  margin: auto;
}

.services-header {
  text-align: center;
  margin-bottom: 40px;
}

.services-title {
  font-size: 36px;
  font-weight: 700;
  color: #111827;
}

/* GRID FIX */
/* .services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
} */ 

/* CARD DESIGN */
.services-section {
  background: #FFFFFF;
  padding: 60px 40px;
  margin-bottom: 80px;
  border-radius: 20px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  transition: all 0.3s ease;
}

.services-section:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 48px rgba(15, 23, 42, 0.12);
}

.services-container {
  max-width: 1200px;
  margin: auto;
}
.services-header {
  margin-bottom: 50px;
}

.services-grid {
  margin-top: 20px;
}
/* ICON */
.service-icon {
  font-size: 28px;
  color: #4F46E5;
  margin-bottom: 15px;
}

/* TEXT */
.service-title {
  font-size: 18px;
  font-weight: 600;
  color: #111827;
  margin-bottom: 10px;
}

.service-description {
  font-size: 14px;
  color: #6B7280;
  margin-bottom: 15px;
}

/* BUTTON */
.service-link {
  display: inline-block;
  padding: 8px 14px;
  background: #4F46E5;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  font-size: 13px;
  transition: 0.3s;
}

.service-link:hover {
  background: #3730A3;
}


/* ===== ABOUT SECTION CARD FIX ===== */

.about-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  margin-top: 40px;
}

.about-card {
  background: #FFFFFF;
  padding: 25px;
  border-radius: 16px;
  border: 1px solid #E5E7EB;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  transition: 0.3s ease;
  text-align: center;
}

.about-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.about-icon i {
  font-size: 28px;
  color: #4F46E5;
  margin-bottom: 15px;
}

.about-title {
  font-size: 18px;
  font-weight: 600;
  color: #111827;
  margin-bottom: 10px;
}

.about-list {
  list-style: none;
  padding: 0;
}

.about-list li {
  font-size: 14px;
  color: #6B7280;
  margin-bottom: 8px;
}

/* SECTION SPACING SYSTEM (GLOBAL FIX) */

.services-section,
.key-benefits,
.how-it-works,
.smart-village-office,
.village-history {
  margin-bottom: 80px;
}

/* ===== SERVICES GRID FIX ===== */
.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 25px;
  margin-top: 40px;
}

/* ===== SERVICE CARD FIX ===== */
.service-card {
  background: #FFFFFF;
  padding: 25px;
  border-radius: 16px;
  border: 1px solid #E5E7EB;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}

.service-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.1);
}

/* ===== FIX TEXT ALIGNMENT ===== */
.service-content {
  text-align: left;
}

/* ===== SECTION SPACING FIX ===== */
.services-section {
  margin-top: 60px;
  margin-bottom: 100px;
}

/* ===== FIX GAP BEFORE HOW IT WORKS ===== */
.how-it-works {
  margin-top: 60px;
}

footer {
  background-color: #0F172A;
  padding: 60px 40px 30px;
}

/* MAIN GRID */
.footer-container {
  max-width: 1200px;
  margin: auto;
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 40px;
}

/* LEFT COLUMN */
.f-info {
  color: #CBD5E1;
}

.f-info .f-h2 {
  font-size: 22px;
  font-weight: 700;
  color: #FFFFFF;
}

.f-line {
  width: 60px;
  height: 3px;
  background: #6366F1;
  margin: 15px 0 20px;
}

.f-info p {
  font-size: 14px;
  margin-bottom: 10px;
}

/* LINKS + SOCIAL */
.f-links,
.f-social {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.f-links-head,
.f-join-head {
  font-size: 18px;
  font-weight: 600;
  color: #FFFFFF;
  margin-bottom: 10px;
}

.f-links a,
.f-social a {
  color: #CBD5E1;
  text-decoration: none;
  font-size: 14px;
  transition: 0.3s;
}

.f-links a:hover,
.f-social a:hover {
  color: #FFFFFF;
  transform: translateX(5px);
}

/* ===== COPYRIGHT FIX ===== */
.copyright {
  text-align: center;
  padding: 20px;
  background: #020617;
  color: #94A3B8;
  font-size: 13px;
  border-top: 1px solid #1E293B;
}

.copyright a {
  color: #94A3B8;
  text-decoration: none;
}

.copyright a:hover {
  color: #FFFFFF;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .footer-container {
    grid-template-columns: 1fr;
    text-align: center;
  }

  .f-line {
    margin: 15px auto;
  }
}

</style>
</head>

<body>


    <!-- main conatiner start here it contains whole page from nav to footer -->
    <div class="main-container" id="main">

        

        <!-- header conatiner start here it contains navbar and heading content and bg image-->

        <header class="header">
            <!-- navbar conatiner start here it contains logo and nav links -->
          <?php include 'nav.php'; ?>
          </header>
            <!-- nav container ends here -->

            <!-- headings container starts here  it contains headings and background image-->
            <div class="hero-section">
              <div class="hero-background">
                <div class="hero-shape shape-1"></div>
                <div class="hero-shape shape-2"></div>
                <div class="hero-shape shape-3"></div>
              </div>
              <div class="hero-container">
                <div class="hero-content">
                  <div class="hero-text">
                    <h1 class="hero-title">Digital Governance Service Portal</h1>
                    <p class="hero-subtitle">Simplifying citizen services with secure and efficient digital solutions for transparent governance and community empowerment.</p>
                    <div class="hero-buttons">
                      <a href="#services" class="hero-btn primary-btn">
                        <i class="fas fa-compass"></i>
                        Explore Services
                      </a>
                      <a href="user/login.php" class="hero-btn secondary-btn">
                        <i class="fas fa-sign-in-alt"></i>
                        Login / Register
                      </a>
                    </div>
                  </div>
                </div>
                <div class="hero-visual">
                  <div class="hero-illustration">
                    <div class="illustration-placeholder">
                      <div class="illustration-icon">
                        <i class="fas fa-landmark"></i>
                      </div>
                      <div class="illustration-elements">
                        <div class="element-1"></div>
                        <div class="element-2"></div>
                        <div class="element-3"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
      
       <!-- headings container ends here -->
      
       <!-- headings container ends here -->
      

        <!-- header container ends here -->

        <!-- second container starts here it  contains about container and gallary container -->
            <!-- about container starts here it contains about & history and geographiic info container -->

            <!-- <div class="about-us-content">
                <h2><span class="about-heading">
                        Well Come</h2> -->

                <!-- about village and history container starts here -->
             
             
             <div class="stats-section fade-in">
                 <div class="stats-wrapper">
                     <div class="stat-item">
                         <div class="stat-icon-wrapper">
                             <i class="fas fa-check-circle"></i>
                         </div>
                         <h3>1000+</h3>
                         <p>Services Delivered</p>
                     </div>
                     <div class="stat-item">
                         <div class="stat-icon-wrapper">
                             <i class="fas fa-user-check"></i>
                         </div>
                         <h3>500+</h3>
                         <p>Registered Users</p>
                     </div>
                     <div class="stat-item">
                         <div class="stat-icon-wrapper">
                             <i class="fas fa-clock"></i>
                         </div>
                         <h3>24/7</h3>
                         <p>Digital Access</p>
                     </div>
                 </div>
             </div>
             <div class="content-wrapper">
             <div class="smart-village-office slide-up" >
                    <div class="office-heading"><h2 id="office-heading"> Digital Service Center</h2></div> 
                    <div class="colored-line"><span class="left"></span>
                    <span class="right"></span></div>
                   
                  <div class="services-grid">
                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-rocket"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Fast & Efficient</h3>
                        <p class="service-description">Paperless delivery of essential services with fast approvals and streamlined workflows.</p>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Secure & Reliable</h3>
                        <p class="service-description">Enterprise-grade security and trusted data protection for every citizen interaction.</p>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-mobile-alt"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Multi-Channel Access</h3>
                        <p class="service-description">Access the portal on web, mobile, and public kiosks for complete convenience.</p>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-users"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Citizen-Centric</h3>
                        <p class="service-description">Designed around citizens with intuitive interfaces and easy step-by-step guidance.</p>
                      </div>
                    </div>
                  </div>
              </div>

                <div class="village-history fade-in"  id="about">
                   <div class="history-heading" ><h2><span class="about-head1">About the Portal</span></h2></div>
                   <div class="colored-line"><span class="left"></span>
                    <span class="right"></span></div>
                   <div class="history-content">
                        <div class="about-grid">
                          <div class="about-card">
                            <div class="about-icon">
                              <i class="fas fa-bullseye"></i>
                            </div>
                            <h3 class="about-title">Mission</h3>
                            <ul class="about-list">
                              <li>Democratize government services through technology</li>
                              <li>Ensure equal access for all citizens</li>
                              <li>Eliminate geographical barriers</li>
                            </ul>
                          </div>

                          <div class="about-card">
                            <div class="about-icon">
                              <i class="fas fa-eye"></i>
                            </div>
                            <h3 class="about-title">Vision</h3>
                            <ul class="about-list">
                              <li>Create seamless digital ecosystem</li>
                              <li>Lead India in digital governance</li>
                              <li>24/7 citizen service access</li>
                            </ul>
                          </div>

                          <div class="about-card">
                            <div class="about-icon">
                              <i class="fas fa-cogs"></i>
                            </div>
                            <h3 class="about-title">Services</h3>
                            <ul class="about-list">
                              <li>Certificate issuance & verification</li>
                              <li>Permit applications & renewals</li>
                              <li>Complaint management system</li>
                            </ul>
                          </div>
                        </div>
                       
                        <!-- <p> 
                            <a href="about.html" target="_blank"><i class="fa-solid fa-circle-arrow-right"></i> &nbsp;
                                &nbsp;</i>see more</i></a>
                        </p> -->
                    
                        <!-- history text-info container ends here -->

                        <!-- history image container starts here -->

                        <!-- history image container ends here -->

                </div>    
                </div>

                <!-- about village container ends here -->

                <!-- gallary  starts here -->


                <!-- key benefits section starts here -->
                <div class="key-benefits slide-up" id="benefits">
                <div class="container">
                  <div class="benefits-head"><h2><span class="benefits-title">Key Benefits</span></h2></div>
                  <div class="colored-line"><span class="left"></span>
                    <span class="right"></span></div>
                  <div class="benefits-grid">
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">24/7 Accessibility</h3>
                        <p>Access government services anytime, anywhere through our web and mobile platforms. No waiting periods, no office hours restrictions.</p>
                      </div>
                    </div>
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">Secure & Private</h3>
                        <p>Your data is protected with enterprise-grade security. All transactions are encrypted and compliant with privacy regulations.</p>
                      </div>
                    </div>
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-bolt"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">Fast Processing</h3>
                        <p>Experience rapid service delivery with automated workflows and instant approvals for eligible applications.</p>
                      </div>
                    </div>
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-mobile-alt"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">Mobile Friendly</h3>
                        <p>Full responsive design works perfectly on smartphones, tablets, and desktops for convenient access on any device.</p>
                      </div>
                    </div>
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">User Friendly</h3>
                        <p>Intuitive interface designed for citizens of all ages and technical backgrounds with step-by-step guidance.</p>
                      </div>
                    </div>
                    <div class="benefit-card">
                      <div class="benefit-icon">
                        <i class="fas fa-chart-line"></i>
                      </div>
                      <div class="benefit-content">
                        <h3 class="benefit-title">Real-time Tracking</h3>
                        <p>Monitor application status in real-time with instant notifications and detailed progress updates.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
                <!-- key benefits section ends here -->

                <!-- services section starts here -->
                <div class="services-section fade-in" id="services">
                  <div class="services-container">
                    <div class="services-header">
                      <h2 class="services-title">Our Services</h2>
                      <div class="colored-line"><span class="left"></span><span class="right"></span></div>
                    </div>
                    <div class="services-grid">
                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-certificate"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Certificate Services</h3>
                        <p class="service-description">Apply for birth, death, marriage, and residential certificates online.</p>
                        <a href="services/birth_certificate_form.php" class="service-link">Access Service</a>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-comments"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Complaint Management</h3>
                        <p class="service-description">Submit and track complaints with real-time status updates.</p>
                        <a href="citizen-corner/citizen-corner.php" class="service-link">Access Service</a>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-file-contract"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">No Objection Certificates</h3>
                        <p class="service-description">Apply for NOC certificates for property and business requirements.</p>
                        <a href="services/NoObjection-Certificate_form.php" class="service-link">Access Service</a>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-home"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Residential Certificates</h3>
                        <p class="service-description">Obtain residential certificates for property verification.</p>
                        <a href="services/residential_certificate_form.php" class="service-link">Access Service</a>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-user-check"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Senior Citizen Certificates</h3>
                        <p class="service-description">Apply for senior citizen certificates and age-related benefits.</p>
                        <a href="services/seniar-citizen-certificate_form.php" class="service-link">Access Service</a>
                      </div>
                    </div>

                    <div class="service-card">
                      <div class="service-icon">
                        <i class="fas fa-ring"></i>
                      </div>
                      <div class="service-content">
                        <h3 class="service-title">Marriage Certificates</h3>
                        <p class="service-description">Register marriages and obtain marriage certificates online.</p>
                        <a href="services/marriage_certificate_form.php" class="service-link">Access Service</a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- services section ends here -->

        <!-- ----------------how it works section starts here ------------------->
                    <div class="how-it-works fade-in" id="how-it-works">
                      <div class="works-head"><h2><span class="gallary-head1">How it Works</span></h2></div>
                        <div class="colored-line"><span class="left"></span>
                          <span class="right"></span></div>
                          <div class="steps-container">
                            <div class="step">
                              <div class="step-icon">
                                <i class="fas fa-user-plus"></i>
                              </div>
                        
                              <h3 class="step-title">Register/Login</h3>
                              <p class="step-description">Create an account or sign in to access the portal services securely.</p>
                            </div>

                            <div class="step-arrow">
                              <i class="fas fa-arrow-right"></i>
                            </div>

                            <div class="step">
                              <div class="step-icon">
                                <i class="fas fa-file-alt"></i>
                              </div>
                              
                              <h3 class="step-title">Submit Request</h3>
                              <p class="step-description">Choose your service and submit the required documents and information.</p>
                            </div>

                            <div class="step-arrow">
                              <i class="fas fa-arrow-right"></i>
                            </div>

                            <div class="step">
                              <div class="step-icon">
                                <i class="fas fa-user-check"></i>
                              </div>
                              
                              <h3 class="step-title">Admin Verification</h3>
                              <p class="step-description">Our team reviews and verifies your application for accuracy and completeness.</p>
                            </div>

                            <div class="step-arrow">
                              <i class="fas fa-arrow-right"></i>
                            </div>

                            <div class="step">
                              <div class="step-icon">
                                <i class="fas fa-check-circle"></i>
                              </div>
                           
                              <h3 class="step-title">Get Service Output</h3>
                              <p class="step-description">Receive your certificate or service output digitally with tracking confirmation.</p>
                            </div>
                          </div>
                </div>

        </section>
        </div>
        <!-- second container ends here -->

    </div>
    <!-- main container ends here -->

        <!-- footer start here  -->

        <footer>
            <div class="footer-container">
                <!-- footer portal info container starts here -->
                <div class="f-info" id="footer">
                    <h2 class="f-h2">Digital Governance Service Portal</h2>
                    <div class="f-line"></div>
                    <p style="font-size: 0.9rem; color: #CBD5E1; margin-bottom: 15px;"><em>A unified platform providing digital access to essential government <br>services with transparency and efficiency.</em></p>
                    <p class="f-addrs"><i class="fa-solid fa-location-dot"></i><strong>&nbsp; Address:</strong> Gram Panchayat Office, Maharashtra</p>
                    <p class="f-con-email"><strong><i class="fa-regular fa-envelope"></i> Email:</strong> <a href="mailto:support@digitalportal.in">support@digitalportal.in</a></p>
                    <p class="f-day"><strong>Working Hours:</strong> Mon–Fri | 9:30 AM – 5:45 PM</p>
                </div>
                <!-- footer portal info container ends here -->

                <!-- footer quick links container starts here -->
                <div class="f-links">
                    <p class="f-links-head">Quick Links <i class="fa-sharp fa-solid fa-link"></i></p>
                    <span><a href="index.php"><i class="fa-sharp fa-solid fa-house"></i> Home</a></span>
                    <span><a href="index.php#about"><i class="fa-solid fa-circle-info"></i> About Portal</a></span>
                    <span><a href="services/services.php"><i class="fa-solid fa-desktop"></i> Services</a></span>
                    <span><a href="citizen-corner/citizen-corner.php"><i class="fa-solid fa-users"></i> Citizen Corner</a></span>
                    <span><a href="notice/notice.php"><i class="fa-solid fa-bell"></i> Notices</a></span>
                </div>
                <!-- footer quick links container end here -->

                <!-- footer services shortcuts container starts here -->
                <div class="f-links">
                    <p class="f-links-head">Service Shortcuts <i class="fa-solid fa-certificate"></i></p>
                    <span><a href="services/birth_certificate_form.php"><i class="fa-solid fa-file"></i> Birth Certificate</a></span>
                    <span><a href="services/marriage_certificate_form.php"><i class="fa-solid fa-heart"></i> Marriage Certificate</a></span>
                    <span><a href="services/NoObjection-Certificate_form.php"><i class="fa-solid fa-check"></i> NOC Certificate</a></span>
                    <span><a href="citizen-corner/complaints.php"><i class="fa-solid fa-comment"></i> File Complaint</a></span>
                </div>
                <!-- footer services shortcuts container ends here -->

                <!-- footer social links container starts here -->
                <div class="f-social">
                    <p class="f-join-head">Follow Us <i class="fa-solid fa-share-nodes"></i></p>
                    <span><a href="#"><i class="fa-brands fa-facebook"></i> Facebook</a></span>
                    <span><a href="#"><i class="fa-brands fa-instagram"></i> Instagram</a></span>
                    <span><a href="#"><i class="fa-brands fa-x-twitter"></i> Twitter (X)</a></span>
                    <span><a href="#"><i class="fa-brands fa-youtube"></i> YouTube</a></span>
                </div>
                <!-- footer social links container ends here -->
            </div>
        </footer>
        <!-- footer container ends here -->
    
    <div class="copyright">
      <p>© 2026 SmartGram Portal. All rights reserved.</p>
   <p>Last reviewed and updated on 3rd march 2025</p>   
    </div>
</body>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate');
      }
    });
  }, observerOptions);
  const elements = document.querySelectorAll('.fade-in, .slide-up');
  elements.forEach(el => observer.observe(el));
});
</script>
<script src="app.js"></script>
</html>

