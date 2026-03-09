<!DOCTYPE html> 
<html lang="en">
    <head>
         <script  type="text/javascript"  src="<?php echo base_url() ?>assets/security/resrtiction.js"></script> 

        <?php $this->load->view('partials/metadata'); ?>
        <?php
          if($this->config->item('clear_cache') ==  '1')
          {
            header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
            header("Cache-Control: post-check=0, pre-check=0", false);
            header("Pragma: no-cache");
          }
        ?>
        <style>
            #page-wrapper{
                padding: 5px;
                background-color: #fcfcfc;
            }
            .panel-body {
                padding: 0px;
            }
        </style>
    </head>
    <body class="internal"  oncontextmenu="return false">
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
                <!-- navbar-top-links -->
                <?php $this->load->view('partials/top_navbar.php'); ?>
                <!--/.navbar-top-links -->
                <?php $this->load->view('partials/sidebar.php'); ?>
                <!-- /.navbar-static-side -->
            </nav>
            <!-- Page Content -->
            <!-- Page Content -->
            <div id="page-wrapper"class="cell-right-side right-side corner-all">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="title">
                            <?php echo $title; ?>
                        </div>
                        <div class="">

                            <?php if ($this->session->flashdata('message')): ?>
                                <div class="panel-body">
                                    <div class="alert alert-success">
                                        <?php echo $this->session->flashdata('message'); ?>
                                    </div>
                                </div>
                            <?php elseif ($this->session->flashdata('info')): ?>
                                <div class="panel-body">
                                    <div class="alert alert-info">
                                        <?php echo $this->session->flashdata('info'); ?>
                                    </div>
                                </div>
                            <?php elseif ($this->session->flashdata('warning')): ?>
                                <div class="panel-body">
                                    <div class="alert alert-warning">
                                        <?php echo $this->session->flashdata('warning'); ?>
                                    </div>
                                </div>
                            <?php elseif ($this->session->flashdata('danger')): ?>
                                <div class="panel-body">
                                    <div class="alert alert-danger">
                                        <?php echo $this->session->flashdata('danger'); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="panel-body">
                                <p><?php $this->load->view($main_content); ?></p>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
            </div>

            <!-- /#page-wrapper -->
        </div>

        <?php $this->load->view('partials/footer'); ?>
    </body>
</html>
