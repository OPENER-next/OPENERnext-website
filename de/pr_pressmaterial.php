<?php include ("header.inc"); ?>
<script>
  var currentPage = "prPressmaterialPage";
</script>
<div class="box">
  <div class="page-header">
    <h1>Pressematerial</h1>
  </div>
  <div class="col-sm-12">

    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
      <div class="panel panel-default">
        <div class="panel-heading" role="tab" id="headingOne">
          <h4 class="panel-title">
            <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
              <span class="more_less_icon glyphicon glyphicon-chevron-down" style="color: inherit;"></span>
                Bilder
            </a>
          </h4>
        </div>
        <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
          <div class="panel-body">

            <div class="row">
              <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a download="opener_next-concept.jpg" href="../downloads/pr/opener_next-concept.jpg" target="_blank" rel="noopener">
                  <img class="thumbnail img-responsive" src="../downloads/pr/opener_next-concept.jpg" alt="OPENER next - Indoor-Navigations-Konzept">
                </a>
		<p class="small">Titel: OPENER next - Indoor-Navigations-Konzept</p>
		<p class="small">Quelle: OPENER next/TU Chemnitz</p>
              </div>
              <div class="col-lg-3 col-md-4 col-xs-6 thumb">
                <a download="opener_next-mockup.jpg" href="../downloads/pr/opener_next-mockup.jpg" target="_blank" rel="noopener">
                  <img class="thumbnail img-responsive" src="../downloads/pr/opener_next-mockup.jpg" alt="OPENER next - App-Mockup">
                </a>
		<p class="small">Titel: OpenStop - App-Mockup</p>
		<p class="small">Quelle: OPENER next/TU Chemnitz</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="panel panel-default">
        <div class="panel-heading" role="tab" id="headingThree">
            <h4 class="panel-title">
              <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  <span class="more_less_icon glyphicon glyphicon-chevron-down" style="color: inherit;"></span>
                  Broschüren
              </a>
            </h4>
        </div>
        <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
            <div class="panel-body">
                <!-- <p><a class="tucicon-link-extern" href="../downloads/pr/opener_next_overview_flyer_2021.pdf" target="_blank">Überblick-Broschüre</a></p> -->
            </div>
        </div>
      </div>

    </div>
  </div>
</div>
<?php include ("footer.inc"); ?>
