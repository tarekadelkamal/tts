<!DOCTYPE html>
<html lang="en">  
    <head> 
        <?php $this->load->view('partials/metadata'); ?>
    </head>
    <body class="internal">
        <div id="wrapper">
            <!-- Page Content -->
            <div id="page-wrapper" style="margin: 0 0 0 0px;">
                <div class="container-fluid">
                    <div class="row">
                        <br/>
                        <div class="col-lg-12">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <?php echo $title; ?>
                                </div>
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
                                        <h2>You do not have permisson to send SMS !!!</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </div>
        <!-- /#page-wrapper -->


        <?php $this->load->view('partials/footer'); ?>
    </body>
</html>