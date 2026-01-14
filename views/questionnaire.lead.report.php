<?php include("lib/conf.php"); ?>
<?php $temp = $data['result_data']; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.79.0">
    <title>Test</title>

    <!--bootstrap-->
    <link rel="stylesheet" type="text/css" media="all" href="https://getbootstrap.com/docs/5.0/dist/css/bootstrap.min.css" title="win2k-1" />
    <link rel="stylesheet" type="text/css" media="all" href="https://getbootstrap.com/docs/5.0/examples/carousel/carousel.css" title="win2k-1" />
    
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
    <link rel="manifest" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/manifest.json">
    <link rel="mask-icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/safari-pinned-tab.svg" color="#7952b3">
    <link rel="icon" href="https://getbootstrap.com/docs/5.0/assets/img/favicons/favicon.ico">
    <meta name="theme-color" content="#7952b3">    
    <!--ended - bootstrap -->  
    
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script type="text/javascript" src="views/assets/js/questionnaire.js"></script>
    <script type="text/javascript" src="views/assets/js/common.js"></script>

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    
    <!-- Custom styles for this template -->
    <link href="views/assets/css/bootstrap-4.5.3-dist/carousel.css" rel="stylesheet">
  </head>
  <body>
    
<?php include("nav.php"); ?>

<main>

  <div class="container marketing">

    <div class="row featurette">
      <div class="col-md-12">
        <h2 class="featurette-heading">Update Pricing<span class="text-muted">Create Questionnair to Lead</span></h2>
        <p class="lead">Your pricing is based on the questions below.  You can determine when each question shows based on answers to other questions.</p>
						<br clear="all" />
						<div id="client-card">


                                                    <div class="b-client">
                                                        <div class="form-floating mb-3">
                                                            <input type="text" id="br__question_content" class="form-control" value="" />
                                                            <label for="floatingInput">Question</label>
                                                        </div>     
                                                        <div class="form-floating mb-3">
                                                            <select id="br__type" class="form-control">
                                                                                    <option value=""></option>
                                                                                    <option value="ONE PICK">ONE PICK</option>
                                                                                    <option value="ALL PICK">ALL PICK</option>
                                                                                    <option value="FILL-IN">FILL-IN</option>
                                                            </select>                                     
                                                            <label for="floatingInput">Select Type</label>
                                                        </div>
                                                        <div class="form-floating mb-3">
                                                            <input type="text" id="br__asc_order" class="form-control" value="" />
                                                            <label for="floatingInput">Asc Order</label>
                                                        </div>     
                                                        <div class="form-floating mb-3">
                                                            <input id="br__submit" class="btn btn-primary" value="Submit" type="button" />
                                                        </div>     
                                                    </div>
                                                    <?php include("common.processes_container.php"); ?>
                                                    <div class="row" id="next"></div>                                                     
                                                    
       


						<hr class="featurette-divider">
                        
						<table class="table table-bordered invoice-hist">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>QUESTION</th>
                                    <th>TYPE</th>
                                    <th>ASC ORDER</th>
                                    <th>ANSWERS</th>
                                </tr>
                            </thead>
                            <tbody>
                           
							<?php for ($x = 0; $x< count($temp); $x++) { ?>
                                <tr>
                                    <td class="col-md-2">
                                        <p><?php echo $temp[$x]['id']; ?></p>
                                    </td>        
                                    <td class="col-md-2">
                                        <p><?php echo $temp[$x]['question_content']; ?></p>
                                    </td>                                                            
                                    <td class="col-md-2">
                                        <p><?php echo $temp[$x]['type']; ?></p>
                                    </td>
                                    <td class="col-md-2">
                                        <p><?php echo $temp[$x]['asc_order']; ?></p>
                                    </td>
                                    <td>
                                        <p>
                                            <button type="button" class="btn btn-primary" id="br__open_answers" onClick="javascript: selected_question_id = <?php echo $temp[$x]['id']; ?>; btn_type = 'answers'; " data-bs-toggle="modal" data-bs-target="#exampleModal">
                                              Open <span class="badge bg-secondary"><?php echo $temp[$x]['ans_counter']; ?></span>
                                            </button>  
                                            <button type="button" class="btn btn-primary" id="br__open_answers" onClick="javascript: selected_question_id = <?php echo $temp[$x]['id']; ?>; btn_type = 'answers_add'; " data-bs-toggle="modal" data-bs-target="#exampleModal">+</button>                                             
										</p>
                                    </td>
                                </tr>
							<?php } ?>                                
                            </tbody>
                        </table></div>                                
                        <?php include("common.processes_container.php"); ?>
                        <div class="row" id="next"></div>          
      </div>
    </div>

	<hr class="featurette-divider">
    
  </div><!-- /.container -->


    <!-- Modal -->
    <form id="answers_update_form">
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Update Answers</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div id="popup_container">
		  </div>          
          <div id="popup_container_result">
		  </div>          
        </div>
      </div>
    </div>
	</form>

	<?php include("footer.php"); ?>
</main>
  </body>
</html>
