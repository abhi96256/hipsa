<?php
include('common/header.php');
?>
            
            <div class="content-wrapper">
                
                
                <section class="content">
                    <form id="srch_form" method="get">
                        <label for="from">From</label>
                        <input type="text" id="from" name="from" autocomplete="off">
                        <label for="to">to</label>
                        <input type="text" id="to" name="to" autocomplete="off">
                        <button type="submit" class="btn btn-info">Submit</button>
                    </form>
                    <?php
                    //date_default_timezone_set("Asia/Bangkok");
                    $conn = new mysqli('localhost', 'mudgiltechs', 'mudgiltechs@6690', 'mudgiltechs');
                    //$conn = new mysqli('localhost', 'root', '', 'test');
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    $from = (isset($_GET['from']))?date('Y-m-d',strtotime($_GET['from'])):'';
                    $to = (isset($_GET['to']))?date('Y-m-d',strtotime($_GET['to'])):'';
                    
                    if($from == '1970-01-01' && $to == '1970-01-01') {
                        $where = "WHERE 1'";
                    }
                    else if($from <> '' && $to <> '') {
                        $where = "WHERE DATE(date) BETWEEN '$from' AND '$to'";
                    } else {
                        $where = "WHERE 1";
                    }
                    
                    
                    $sql = "SELECT * FROM tbl_empResume $where";
                    //echo $sql;
                    $result = $conn->query($sql);
                    ?>
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="box">
                                <div class="box-body">
                                    <table id="example2" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Location</th>												
                                                <th>Message</th>												
                                                <th>Resume</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            
											$i=1;
                                            if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $row['req_name']; ?></td>
                                                <td><?php echo $row['req_email']; ?></td>
                                                <td><?php echo $row['req_phone']; ?></td>
                                                <td><?php echo $row['req_location']; ?></td>
												<td><?php echo $row['req_msg']; ?></td>
												<td><?php echo $row['req_resume']; ?></td>     
                                                <td><?php echo date('D d M y', strtotime($row['created_date'])); ?></td>
                                            </tr>
                                            <?php $i++; }} $conn->close(); ?>
                                            
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Location</th>												
                                                <th>Message</th>												
                                                <th>Resume</th>
                                                <th>Date</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-xs-8"></div>
                        <div class="col-xs-4">
                            <a href="exporttocsvcareer.php" type="button" class="btn btn-block btn-primary btn-lg">Export</a>
                        </div>
                    </div>
                </section>
            </div>
<?php
include('common/footer.php');
?>