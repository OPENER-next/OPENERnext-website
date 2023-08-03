<!DOCTYPE html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Die 3 Meta-Tags oben *müssen* zuerst im head stehen; jeglicher sonstiger head-Inhalt muss *nach* diesen Tags kommen -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="64x64" href="../img/opener_next-favicon.png">

    <title>OPENER next</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/fontawesome_all.css" rel="stylesheet">
    <link href="../css/custom.css" rel="stylesheet">
  </head>
  <body>
    <div class="brand">
      <img class="img-responsive center-block" src="../img/opener_next-logo-text.svg" alt="">
    </div>
    <div class="address-bar"></div>

    <div class="container"> <!-- Main Container -->

    <!-- Navigation -->
      <nav class="navbar navbar-default" role="navigation">
        <div class="container-fluid">
          <!-- Brand and toggle get grouped for better mobile display -->
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
              <span class="sr-only">Toggle Navigation</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
            <!-- navbar-brand is hidden on larger screens, but visible when the menu is collapsed -->
            <a class="navbar-brand" href="index.php">
              <img style="display: inline-block;" alt="OPENER next-Logo" src="../img/opener_next-logo-text.svg" alt="">
            </a>
          </div>
          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
              <li id="indexPage">
                <a href="index.php">Start</a>
              </li>
              <li id="newsPage">
                  <a href="news.php">Aktuelles</a>
              </li>
              <li id="projectPage">
                  <a href="project.php">Projekt</a>
              </li>
              <li id="partnerPage">
                <a href="partner.php">Partner</a>
              </li>
              <!-- <li id="publicationsPage"><a href="publications.php">Veröffentlichungen</a></li> -->
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Öffentlichkeitsarbeit <span class="caret"></span></a>
                <ul class="dropdown-menu">
                  <li id="prPressmaterialPage"><a href="pr_pressmaterial.php">Pressematerial</a></li>
                  <li id="prMediaReviewPage"><a href="pr_mediareview.php">Medienspiegel</a></li>
                </ul>
              </li>
              <li id="contactPage">
                <a href="contact.php">Kontakt</a>
              </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
              <li role="separator" class="nav-divider "></li>
              <li>
                <a target="_blank" rel="noopener" title="OpenStop bei Google Play" href="https://play.google.com/store/apps/details?id=de.tu_chemnitz.etit.sse.openstop" ><i class="fab fa-google-play"></i><span class="visible-xs-inline">OpenStop bei Google Play</span></a>
              </li>
              <li>
                <a target="_blank" rel="noopener" title="OpenStop im App Store" href="https://apps.apple.com/de/app/openstop/id6444187660" ><i class="fab fa-app-store-ios"></i><span class="visible-xs-inline">OpenStop im App Store</span></a>
              </li>
              <li>
                <a target="_blank" rel="noopener" title="GitHub-Repository für OpenStop" href="https://github.com/OPENER-next/OpenStop" ><i class="fab fa-github"></i><span class="visible-xs-inline">OpenStop bei GitHub</span></a>
              </li>
            </ul>

            <!-- Multi-Language Support -->
            <!-- <ul class="nav navbar-nav navbar-right">
              <li role="separator" class="nav-divider "></li>
              <li>
                <a id="languageToggleElement" href="#" onclick="languageToggle()" ></a>
              </li>
            </ul> -->
          </div><!-- /.navbar-collapse -->
        </div><!-- /.container-fluid -->
      </nav>
