<?php include('header.php'); ?>
<style>
/* Container */
#contain {
  width: 90%;
  margin: auto;
  font-family: "Segoe UI", Arial, sans-serif;
  line-height: 1.6;
  padding: 20px 0;
}

a { text-decoration: none; color: inherit; }

/* Header */
header {
  background: #0a192f;
  color: #fff;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
}
header img { height: 55px; }
header .contact { font-size: 0.9rem; color: #facc15; }

/* Navigation */
nav {
  background: #112240;
}
nav ul {
  list-style: none;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
}
nav li { margin: 0; }
nav a {
  display: block;
  padding: 12px 20px;
  color: #fff;
  font-weight: 500;
  transition: all 0.3s;
}
nav a:hover {
  background: #233554;
  color: #facc15;
}
/* Headings */
#contain h1 {
  text-align: center;
  color: #0a192f; /* navy */
  margin-bottom: 10px;
  font-size: 2rem;
}
#contain hr {
  border: none;
  height: 3px;
  background: #facc15; /* yellow */
  margin: 10px auto 20px;
  width: 80px;
  border-radius: 2px;
}

/* Paragraphs */
#contain p, #para {
  font-size: 18px;
  color: #333;
  margin-bottom: 15px;
  text-align: justify;
  line-height: 1.7;
}

/* 2-column layout */
.row {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}

.col-6 {
  flex: 0 0 48%;
  box-sizing: border-box;
  background: #ffffff;
  padding: 10px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.col-6:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.col-12 {
  flex: 0 0 100%;
  box-sizing: border-box;
}

/* Images */
.col-6 img {
  max-width: 100%;
  height: auto;
  display: block;
  margin: auto;
  border-radius: 6px;
}

/* Responsive */
@media(max-width: 768px) {
  .col-6 {
    flex: 0 0 100%;
  }
  #contain h1 {
    font-size: 1.5rem;
  }
}
</style>

<div id="contain">
  <div class="row">
    <div class="col-12">
      <h1>ABOUT US</h1>
      <hr>
      <p style="">
        Asia Pacific Solutions Pvt Ltd is India's Leading test prep company offering
        courses and innovative preparatory tools for all the major national and international
        tests. Thinkcell is promoted by alumni of the IIMs and IITs with a presence in more than
        65 cities across India. Thinkcell has trained more than 2,00,000 students in its journey so
        far. With a humble beginning in 2005, THINKCELL has reached many milestones till date.
        The company has 2 main focus areas Post-graduate students and school-going science
        students.
      </p>
      <p>
        Currently, company has now been structured into 4 verticals namely GATEFORUM
        for GATE preparation, YUKTI for preparing students from 8-12 Science division for JEE
        and Medical Entrance, LogIQuest (Kaplan Certified Education Partner) for Education
        Abroad focusing on GRE, GMAT, SAT, TOEFL & USMLE and Testfunda.com for online
        MBA & Bank test preparation market.
      </p>
    </div>

    <div class="col-12" id="paraheader">
      <h1>OUR DIVISIONS</h1>
      <hr>
    </div>

    <div class="col-6"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBTOYNGMHh696IMusxb3fif2CPVhmfhaj3bg&s" alt="Gateforum"></div>
    <div class="col-6"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcStluf-OwdHBHr7bpJ_aqVTK4__m6oNsoy4DQ&s" class="division-logo" alt="Logiquest"></div>

    <div class="col-6" id="para">
      GATEFORUM (a division of Thinkcell learning solutions pvt ltd) was
      founded in 2005 and has been a leader in the GATE preparation industry since its
      inception. The organisation has been continuously innovative and visionary in terms of
      the course structure and testing formats. GATEFORUM has extended its reach across
      65+ cities in India. Currently, GATEFORUM is the only organisation providing 
      comprehensive preparatory tools such as Intensive Classroom Program (ICP), eGATE,
      Gdrive, Correspondence Course (DLP), Online TarGATE - Comprehensive all India Test
      Series with a pan India network of centres
    </div>

    <div class="col-6" id="para">
      LogIQuest (a division of Thinkcell) is an exclusive Kaplan Certified Education Provider
      (KCEP) for the In Person programs across the country and Kaplan's online courses as
      well. LogIQuest brings world class test prep to Indian students along with opportunities
      for international admissions.<br/>
      Test Prep for various international standardized test like GRE, GMAT, SAT, ACT & LSAT,
      English language test like IELTS and TOEFL is offered by LogIQuest, Prep for
      Medical licensure exams like USMLE, NBDE and NCLEX - RN is also available from
      LogIQuest.
    </div>

    <div class="col-6"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSP5bLflDmeV0XgnSPcXBBabEUEBsvn8V5LHw&s" alt="Yukti"></div>
    <div class="col-6"><img src="https://media.licdn.com/dms/image/v2/C4D0BAQFTjZ5uUXIlIw/company-logo_200_200/company-logo_200_200/0/1675846665699/testfundacom_logo?e=2147483647&v=beta&t=k6rgzyPk07NYssb1ePNvz2yTqyObh_E86eVNXxTpquM" alt="Testfunda"></div>

    <div class="col-6" id="para">
      Yukti is an IIT alumni body offering training and guidance to std 8 to 12 students aspiring
      to get into the premier engineering and medical institutes in the country. The aim of the
      Yukti team is to deliver quality coaching and guidance to bright students in their quest
      towards gaining entry into the hallowed portals of renowned educational institutes
      across the country. Yukti achieves the above through an optimal mix of highly qualified
      faculty, comprehensive study material and regular tests and monitoring. All the various
      study programmes conducted by Yukti have been designed, prepared, executed and
      coordinated by a core team of IIT alumni and Doctors.
    </div>

    <div class="col-6" id="para">
      Testfunda.com (Enabilon learning Pvt Ltd, a Thinkcell company) is the
      national leader in online aptitude test prep focusing on MBA and Bank PO test prep
      market. Testfunda has a strong technology focus - online, android app & analytics
      trusted by 6.1 lac+ registered users and 250+ institutional partners.
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
