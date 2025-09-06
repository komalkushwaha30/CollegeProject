<?php
include('header.php');
?>

<style>
/* ==== Reset ==== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Segoe UI", Arial, sans-serif;
  background: #f4f7fa;
  color: #333;
  line-height: 1.6;
}


/* Container */
.container {
  width: 90%;
  max-width: 1200px;
  margin: auto;
}

/* Flex row */
.row {
  display: flex;
  flex-wrap: wrap;
  margin: 20px 0;
  gap: 20px;
}

/* Full width column */
.col-12 {
  width: 100%;
}

/* 4 equal columns */
.col-3 {
  flex: 1 1 calc(25% - 20px);
  min-width: 220px;
}

/* 2 equal columns */
.col-6 {
  flex: 1 1 calc(50% - 20px);
  min-width: 300px;
}

/* ==== Modern Slider ==== */
.slider {
  position: relative;
  max-width: 100%;
  height: 400px;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.15);
  margin-bottom: 40px;
}

.slides {
  display: flex;
  transition: transform 0.5s ease-in-out;
}

.slides img {
  width: 100%;
  height: 400px;
  object-fit: cover;
}

.prev, .next {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.5);
  color: white;
  border: none;
  padding: 12px 16px;
  cursor: pointer;
  border-radius: 50%;
  font-size: 20px;
  transition: background 0.3s;
}
.prev:hover, .next:hover {
  background: #fcd535;
  color: #001f3f;
}
.prev { left: 10px; }
.next { right: 10px; }

.dots {
  text-align: center;
  position: absolute;
  bottom: 12px;
  width: 100%;
}
.dots span {
  display: inline-block;
  height: 10px;
  width: 10px;
  background: #ddd;
  margin: 0 5px;
  border-radius: 50%;
  cursor: pointer;
}
.dots .active {
  background: #fcd535;
}

/* ==== Section Headings ==== */
.heading-section {
  background: #001f3f;
  color: white;
  text-align: center;
  padding: 15px;
  border-radius: 6px;
  font-weight: bold;
  transition: all 0.3s;
  cursor: pointer;
}
.heading-section:hover {
  background: #fcd535;
  color: #001f3f;
}

/* ==== Cards ==== */
.section-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  padding: 15px;
  text-align: center;
  transition: transform 0.2s, box-shadow 0.2s;
}
.section-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}
.section-card img {
  width: 100%;
  max-height: 150px;
  object-fit: cover;
  border-radius: 6px;
  margin-bottom: 10px;
}
.section-card td {
  padding: 6px 10px;
  font-size: 0.9rem;
  color: #444;
}

/* ==== Our Divisions ==== */
#paraheader {
  text-align: center;
  margin: 40px 0 20px;
}
#paraheader h1 {
  font-weight: bold;
  color: #001f3f;
}
#para {
  margin-bottom: 20px;
  background: white;
  padding: 15px;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

/* Logo images */
.division-logo {
  display: block;
  margin: 20px auto;
  max-width: 200px;
  height: auto;
  opacity: 0.9;
  transition: transform 0.3s, opacity 0.3s;
}
.division-logo:hover {
  opacity: 1;
  transform: scale(1.05);
}

/* Responsive */
@media (max-width: 768px) {
  .col-3, .col-6 {
    flex: 1 1 100%;
  }
  .slider {
    height: 250px;
  }
  .slides img {
    height: 250px;
  }
}
</style>


<!-- Slider -->
<div class="slider">
  <div class="slides">
    <img src="https://media.istockphoto.com/id/1447901023/photo/mature-businesswoman-working-on-laptop-at-desk-in-office.jpg?s=612x612&w=0&k=20&c=eRY7F0WespNF5xdB8Sm8fAiCsTiLIaKQBowl7JO2458=" alt="1">
    <img src="https://images.ctfassets.net/pdf29us7flmy/2TkW6GD0U1ozZZZT3F7c5u/244501c7e6695a63d2f1656aa92067aa/building-sales-team_shutterstock_381098812_optimized_.jpg" alt="2">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQlvheXLisA3DK56MIYvsOnT_5wmEMDihh18w&s" alt="3">
    <img src="https://www.shutterstock.com/image-photo/friendly-creative-diverse-colleagues-team-600nw-2071198946.jpg" alt="3">
    <img src="https://media.istockphoto.com/id/1436951314/photo/business-woman-talking-to-her-colleagues-during-a-meeting-in-a-boardroom.jpg?s=612x612&w=0&k=20&c=D3IZJj-KqWmsPC6GNcTeno_qrBr6DGubIEMvBw98YBE=" alt="3">
    <img src="https://media.istockphoto.com/id/2103894533/photo/business-people-in-the-office.jpg?s=612x612&w=0&k=20&c=DrnqkuBHgk3_YicnJJwm45HopK626ZqWAmlgUpXaBRc=" alt="3">
  </div>
  <button class="prev">&#10094;</button>
  <button class="next">&#10095;</button>
  <div class="dots"></div>
</div>

<script>
  const slides = document.querySelector('.slides');
  const images = document.querySelectorAll('.slides img');
  const prev = document.querySelector('.prev');
  const next = document.querySelector('.next');
  const dotsContainer = document.querySelector('.dots');

  let index = 0;

  // Create dots
  images.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.addEventListener('click', () => moveToSlide(i));
    dotsContainer.appendChild(dot);
  });

  const dots = document.querySelectorAll('.dots span');
  dots[0].classList.add('active');

  function updateSlider() {
    slides.style.transform = `translateX(${-index * 100}%)`;
    dots.forEach(dot => dot.classList.remove('active'));
    dots[index].classList.add('active');
  }

  function moveToSlide(i) {
    index = i;
    updateSlider();
  }

  next.addEventListener('click', () => {
    index = (index + 1) % images.length;
    updateSlider();
  });

  prev.addEventListener('click', () => {
    index = (index - 1 + images.length) % images.length;
    updateSlider();
  });

  // Auto Slide
  setInterval(() => {
    index = (index + 1) % images.length;
    updateSlider();
  }, 3000);
</script>



<!-- Heading Sections -->
<div class="container">
  <div class="row">
    <div class="col-3 heading-section">BUYING SECTION >></div>
    <div class="col-3 heading-section">GARMENT MANUFACTURERS >></div>
    <div class="col-3 heading-section">TEXTILE INDUSTRY >></div>
    <div class="col-3 heading-section">FASHION RETAIL >></div>
  </div>

  <div class="row">
    <div class="col-3">
      <div class="section-card">
        <img src="https://media.timeout.com/images/105263065/750/422/image.jpg" alt="Buying Section">
        <table>
          <tbody>
            <tr><td>Purchase</td><td>Terrify</td><td>Shopping</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-3">
      <div class="section-card">
        <img src="https://i0.wp.com/lh3.googleusercontent.com/-_3NJBRCSsxc/VroIVoyOH7I/AAAAAAAAAns/rkqtZngh8Oo/s600-Ic42/Sewinig%252520Machine%252520Used%252520by%252520the%252520Operator%252520in%252520Apparel%252520Industry.jpg?resize=600%2C359&ssl=1" alt="Garment Manufacturer">
        <table>
          <tbody>
            <tr><td>Purchase</td><td>Terrify</td><td>Shopping</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-3">
      <div class="section-card">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSB7Qzg31PK56YF0FssKPK2Fv54iKpRoYLCunpFC_zhwZQ0DDNUO_GsOtg82jfcv7oQLUg&usqp=CAU" alt="Textile Industry">
        <table>
          <tbody>
            <tr><td>Purchase</td><td>Terrify</td><td>Shopping</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-3">
      <div class="section-card">
        <img src="https://imgmediagumlet.lbb.in/media/2020/02/5e3bb072cfd7029447ae3b74_1580970098487.jpg" alt="Fashion Retail">
        <table>
          <tbody>
            <tr><td>Purchase</td><td>Terrify</td><td>Shopping</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


<!-- Our Divisions -->
<div class="container">
  <div id="paraheader">
    <h1>OUR DIVISIONS</h1>
    <hr>
  </div>

  <div class="row">
    <div class="col-6">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBTOYNGMHh696IMusxb3fif2CPVhmfhaj3bg&s" class="division-logo" alt="Gateforum">
    </div>
    <div class="col-6">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcStluf-OwdHBHr7bpJ_aqVTK4__m6oNsoy4DQ&s" class="division-logo" alt="Logiquest">
    </div>

    <div class="col-6" id="para">
      GATEFORUM (a division of Thinkcell learning solutions pvt ltd) was founded in 2005 and has been a leader in the GATE preparation industry since its inception. ...
    </div>
    <div class="col-6" id="para">
      LogIQuest (a division of Thinkcell) is an exclusive Kaplan Certified Education Provider (KCEP) for the In Person programs across the country and Kaplan's online courses as well. ...
    </div>

    <div class="col-6">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSP5bLflDmeV0XgnSPcXBBabEUEBsvn8V5LHw&s" class="division-logo" alt="Yukti">
    </div>
    <div class="col-6">
      <img src="https://media.licdn.com/dms/image/v2/C4D0BAQFTjZ5uUXIlIw/company-logo_200_200/company-logo_200_200/0/1675846665699/testfundacom_logo?e=2147483647&v=beta&t=k6rgzyPk07NYssb1ePNvz2yTqyObh_E86eVNXxTpquM" class="division-logo" alt="Testfunda">
    </div>

    <div class="col-6" id="para">
      Yukti is an IIT alumni body offering training and guidance to std 8 to 12 students aspiring to get into the premier engineering and medical institutes in the country. ...
    </div>
    <div class="col-6" id="para">
      Testfunda.com (Enabilon learning Pvt Ltd, a Thinkcell company) is the national leader in online aptitude test prep focusing on MBA and Bank PO test prep market. ...
    </div>
  </div>
</div>

<?php
include('footer.php');
?>
