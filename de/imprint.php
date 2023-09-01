<?php include ("header.inc"); ?>
<script>
  var currentPage = "imprintPage";
</script>

<div class="box">
  <div class="page-header">
    <h1>Impressum</h1>
  </div>
  <div class="col-sm-12">
    <h2 class="intro-text">Technische Umsetzung</h2>
    <h4>René Apitzsch</h4>
      <p>
        Technische Universität Chemnitz<br />
        Professur Schaltkreis- und Systementwurf<br />
        Reichenhainer Straße 70<br />
        09126 Chemnitz<br /><br />

        rene.apitzsch@etit.tu-chemnitz.de
      </p>
  </div>
  <div id="imprintTarget">
    <?php
      include('../php/simple_html_dom.php');
      // Create DOM from URL or file
      $html = file_get_html('https://www.tu-chemnitz.de/tu/impressum.html');

      // Find all images
      foreach($html->find('main') as $element)
        echo $element;
    ?>
  </div>
</div>

<?php include ("footer.inc"); ?>
