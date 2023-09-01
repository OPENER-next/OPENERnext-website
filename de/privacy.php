<?php include ("header.inc"); ?>
<script>
  var currentPage = "datenschutzPage";
</script>   

<div class="box">
  <div class="page-header">
    <h1>Datenschutzerklärung</h1>
  </div>
  <div id="datenschutzTarget">
    <?php
      include('../php/simple_html_dom.php');
      // Create DOM from URL or file
      $html = file_get_html('https://www.tu-chemnitz.de/tu/datenschutz.html');

      // Find all images
      foreach($html->find('main') as $element)
        echo $element;
    ?>
  </div>
</div>
    
<?php include ("footer.inc"); ?>