<?php
$GLOBALS['title'] = "Student Dashboard - HMS";
$page_name = "DashBoard";
require('inc/sessionManager.php');
require('inc/dbPlayer.php');

$ses = new \sessionManager\sessionManager();
$ses->start();

if($ses->isExpired()) {
    header('Location: login.php');
    exit();
}
elseif($ses->Get("userGroupId") == "UG003") {
    header('Location: edashboard.php');
    exit();
}
elseif($ses->Get("userGroupId") == "UG001" || $ses->Get("userGroupId") == "UG002") {
    header('Location: dashboard.php');
    exit();
}
else {
    $studentName = $ses->Get("name");
    $studentId = $ses->Get("userIdLoged");
    $db = new \dbPlayer\dbPlayer();
    $msg = $db->open();

    // Handle Attendance Submission
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnAttend"])) {
        if ($msg == "true") {
            $checkResult = $db->getData("SELECT * FROM attendence WHERE userId='$studentId' AND date=CURDATE()");
            
            if($checkResult && !is_string($checkResult) && !is_bool($checkResult)) {
                if(mysqli_num_rows($checkResult) < 1) {
                    $data = array(
                        'userId' => $studentId,
                        'date' => date("Y-m-d"),
                        'isAbsence' => 'No',
                        'isLeave' => 'No',
                        'remark' => 'Self'
                    );
                    $insertResult = $db->insertData("attendence", $data);
                    
                    if (is_numeric($insertResult)) {
                        echo '<script>alert("Attendance Added Successfully."); window.location="sdashboard.php";</script>';
                    } else {
                        echo '<script>alert("' . $insertResult . '");</script>';
                    }
                } else {
                    echo '<script>alert("Attendance Already Exists for today!");</script>';
                }
            }
        } else {
            echo '<script>alert("' . $msg . '");</script>';
        }
    }

    // Fetch all student data
    if ($msg == "true") {
        
        // 1. Get Student Personal Information
        $studentQuery = "SELECT * FROM studentinfo WHERE userId = '$studentId'";
        $studentResult = $db->getData($studentQuery);
        $studentInfo = array();
        if($studentResult && !is_string($studentResult) && !is_bool($studentResult)) {
            $studentInfo = mysqli_fetch_assoc($studentResult);
        }
        
        // 2. Get Financial Information
        $depositQuery = "SELECT SUM(amount) as total_deposit FROM deposit 
                         WHERE userId = '$studentId' 
                         AND depositDate >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $depositResult = $db->getData($depositQuery);
        $currentDeposit = 0;
        if($depositResult && !is_string($depositResult) && !is_bool($depositResult)) {
            $depositData = mysqli_fetch_assoc($depositResult);
            $currentDeposit = isset($depositData['total_deposit']) ? $depositData['total_deposit'] : 0;
        }
        
          // 3. Get Payment Status (Approved vs Pending)
          $paymentQuery = "SELECT 
                                     SUM(CASE WHEN isApprove = 'Yes' THEN amount ELSE 0 END) as total_paid,
                                     SUM(CASE WHEN isApprove = 'No' THEN amount ELSE 0 END) as total_due
                                 FROM stdpayment 
                                 WHERE userId = '$studentId'";
        $paymentResult = $db->getData($paymentQuery);
        $totalPaid = 0;
        $totalDue = 0;
        if($paymentResult && !is_string($paymentResult) && !is_bool($paymentResult)) {
            $paymentData = mysqli_fetch_assoc($paymentResult);
            $totalPaid = isset($paymentData['total_paid']) ? $paymentData['total_paid'] : 0;
            $totalDue = isset($paymentData['total_due']) ? $paymentData['total_due'] : 0;
        }
        
        // 4. Get Meal Information
        $todayMealQuery = "SELECT SUM(noOfMeal) as today_meal FROM meal 
                           WHERE userId = '$studentId' AND DATE(date) = CURDATE()";
        $todayMealResult = $db->getData($todayMealQuery);
        $todayMeal = 0;
        if($todayMealResult && !is_string($todayMealResult) && !is_bool($todayMealResult)) {
            $mealData = mysqli_fetch_assoc($todayMealResult);
            $todayMeal = isset($mealData['today_meal']) ? $mealData['today_meal'] : 0;
        }
        
        $totalMealQuery = "SELECT SUM(noOfMeal) as total_meal FROM meal 
                           WHERE userId = '$studentId' 
                           AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
        $totalMealResult = $db->getData($totalMealQuery);
        $totalMeal = 0;
        if($totalMealResult && !is_string($totalMealResult) && !is_bool($totalMealResult)) {
            $mealData = mysqli_fetch_assoc($totalMealResult);
            $totalMeal = isset($mealData['total_meal']) ? $mealData['total_meal'] : 0;
        }
        
        // 5. Get Meal Rate
        $rateQuery = "SELECT rate FROM mealrate ORDER BY id DESC LIMIT 1";
        $rateResult = $db->getData($rateQuery);
        $mealRate = 50;
        if($rateResult && !is_string($rateResult) && !is_bool($rateResult)) {
            $rateData = mysqli_fetch_assoc($rateResult);
            $mealRate = isset($rateData['rate']) ? $rateData['rate'] : 50;
        }
        
        // 6. Get Attendance Summary
        $attendanceQuery = "SELECT 
                            COUNT(*) as total_days,
                            SUM(CASE WHEN isAbsence = 'Yes' THEN 1 ELSE 0 END) as absent_days,
                            SUM(CASE WHEN isLeave = 'Yes' THEN 1 ELSE 0 END) as leave_days
                            FROM attendence 
                            WHERE userId = '$studentId' 
                            AND DATE_FORMAT(date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
        $attendanceResult = $db->getData($attendanceQuery);
        $totalDays = 0;
        $absentDays = 0;
        $leaveDays = 0;
        if($attendanceResult && !is_string($attendanceResult) && !is_bool($attendanceResult)) {
            $attData = mysqli_fetch_assoc($attendanceResult);
            $totalDays = isset($attData['total_days']) ? $attData['total_days'] : 0;
            $absentDays = isset($attData['absent_days']) ? $attData['absent_days'] : 0;
            $leaveDays = isset($attData['leave_days']) ? $attData['leave_days'] : 0;
        }
        $presentDays = $totalDays - ($absentDays + $leaveDays);
        $attendancePercentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        // 7. Get Recent Meals (Last 10)
        $recentMealsQuery = "SELECT date, noOfMeal FROM meal 
                             WHERE userId = '$studentId' 
                             ORDER BY date DESC LIMIT 10";
        $recentMeals = $db->getData($recentMealsQuery);
        
        // 8. Get Recent Payments (Last 10)
        $recentPaymentsQuery = "SELECT 
                                    transDate as paymentDate,
                                    paymentBy as paymentType,
                                    amount,
                                    CASE WHEN isApprove = 'Yes' THEN 'P' ELSE 'U' END as status
                                FROM stdpayment 
                                WHERE userId = '$studentId' 
                                ORDER BY transDate DESC LIMIT 10";
        $recentPayments = $db->getData($recentPaymentsQuery);
        
        // 9. Get Notices
        $noticesQuery = "SELECT serial, title, description, 
                         DATE_FORMAT(createdDate,'%D %M,%Y %h:%i:%s %p') as date 
                         FROM notice ORDER BY serial DESC LIMIT 4";
        $notices = $db->getData($noticesQuery);
    }
}
?>

<?php include('./smater.php'); ?>

<style>
    .student-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .stat-card {
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        color: white;
        text-align: center;
    }
    .stat-number {
        font-size: 32px;
        font-weight: bold;
    }
    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }
    .bg-primary-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-success-custom { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: #333; }
    .bg-warning-custom { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
    .bg-danger-custom { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .bg-info-custom { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .info-row {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .info-label {
        font-weight: bold;
        width: 130px;
        display: inline-block;
        color: #555;
    }
    .status-paid { color: green; font-weight: bold; }
    .status-due { color: red; font-weight: bold; }
    .btn-attend {
        margin-top: 20px;
        padding: 10px 25px;
    }
    .progress-bar-custom {
        height: 8px;
        border-radius: 4px;
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="row">
        <div class="col-md-8">
            <div class="student-card">
                <div class="row">
                    <div class="col-md-8">
                        <h2><i class="fa fa-user-graduate"></i> Welcome, <?php echo htmlspecialchars($studentName); ?>!</h2>
                        <p><strong>Student ID:</strong> <?php echo $studentId; ?></p>
                        <p><strong>Room:</strong> <?php echo isset($studentInfo['roomNo']) && $studentInfo['roomNo'] ? $studentInfo['roomNo'] : 'Not Assigned'; ?> | 
                           <strong>Seat:</strong> <?php echo isset($studentInfo['seatNo']) && $studentInfo['seatNo'] ? $studentInfo['seatNo'] : 'Not Assigned'; ?></p>
                    </div>
                    <div class="col-md-4 text-right">
                        <form method="post">
                            <button type="submit" name="btnAttend" class="btn btn-light btn-attend">
                                <i class="fa fa-check-circle"></i> Mark Attendance
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="student-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <h4><i class="fa fa-calendar"></i> Today's Date</h4>
                <h3><?php echo date('d M Y'); ?></h3>
            </div>
        </div>
    </div>

    <!-- Student Personal Information -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-user"></i> Personal Information
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-row">
                                <span class="info-label">Name:</span>
                                <span><?php echo isset($studentInfo['name']) ? $studentInfo['name'] : $studentName; ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Father's Name:</span>
                                <span><?php echo isset($studentInfo['fatherName']) ? $studentInfo['fatherName'] : 'Not Provided'; ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-row">
                                <span class="info-label">Phone:</span>
                                <span><?php echo isset($studentInfo['cellNo']) ? $studentInfo['cellNo'] : 'Not Provided'; ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Email:</span>
                                <span><?php echo isset($studentInfo['email']) ? $studentInfo['email'] : 'Not Provided'; ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-row">
                                <span class="info-label">Room Number:</span>
                                <span><strong><?php echo isset($studentInfo['roomNo']) && $studentInfo['roomNo'] ? $studentInfo['roomNo'] : 'Not Assigned'; ?></strong></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Seat Number:</span>
                                <span><strong><?php echo isset($studentInfo['seatNo']) && $studentInfo['seatNo'] ? $studentInfo['seatNo'] : 'Not Assigned'; ?></strong></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="stat-card bg-primary-custom">
                <div class="stat-number">PKR <?php echo number_format($currentDeposit, 0); ?></div>
                <div class="stat-label">Current Deposit (30 Days)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-success-custom">
                <div class="stat-number"><?php echo $totalMeal; ?></div>
                <div class="stat-label">Total Meals (30 Days)</div>
                <small>Today: <?php echo $todayMeal; ?> meals</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-warning-custom">
                <div class="stat-number">PKR <?php echo number_format($totalMeal * $mealRate, 0); ?></div>
                <div class="stat-label">Total Meal Cost</div>
                <small>Rate: PKR <?php echo $mealRate; ?>/meal</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-info-custom">
                <div class="stat-number"><?php echo $presentDays . '/' . $totalDays; ?></div>
                <div class="stat-label">Attendance (This Month)</div>
                <small><?php echo $attendancePercentage; ?>% Present</small>
            </div>
        </div>
    </div>

    <!-- Payment Status -->
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <i class="fa fa-credit-card"></i> Payment Status
                </div>
                <div class="panel-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Total Paid</th>
                            <td class="status-paid">PKR <?php echo number_format($totalPaid, 0); ?></td>
                        </tr>
                        <tr>
                            <th>Total Due</th>
                            <td class="status-due">PKR <?php echo number_format($totalDue, 0); ?></td>
                        </tr>
                        <tr>
                            <th>Overall Status</th>
                            <td>
                                <?php if($totalDue == 0): ?>
                                    <span class="label label-success">Fully Paid ✓</span>
                                <?php else: ?>
                                    <span class="label label-danger">Pending: PKR <?php echo number_format($totalDue, 0); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <i class="fa fa-bar-chart"></i> Attendance Progress
                </div>
                <div class="panel-body">
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar progress-bar-success" style="width: <?php echo $attendancePercentage; ?>%">
                            <?php echo $attendancePercentage; ?>%
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-xs-3">
                            <h4><?php echo $presentDays; ?></h4>
                            <small>Present</small>
                        </div>
                        <div class="col-xs-3">
                            <h4 class="text-danger"><?php echo $absentDays; ?></h4>
                            <small>Absent</small>
                        </div>
                        <div class="col-xs-3">
                            <h4 class="text-warning"><?php echo $leaveDays; ?></h4>
                            <small>Leave</small>
                        </div>
                        <div class="col-xs-3">
                            <h4><?php echo $totalDays; ?></h4>
                            <small>Total Days</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Meals & Recent Payments -->
    <div class="row">
        <div class="col-md-6">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-cutlery"></i> Recent Meals (Last 10)
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Meals</th>
                                    <th>Cost (PKR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if($recentMeals && !is_string($recentMeals) && !is_bool($recentMeals) && mysqli_num_rows($recentMeals) > 0) {
                                    while($meal = mysqli_fetch_assoc($recentMeals)) {
                                        echo "<tr>";
                                        echo "<td>" . date('d M Y', strtotime($meal['date'])) . "</td>";
                                        echo "<td>" . $meal['noOfMeal'] . "</td>";
                                        echo "<td>" . number_format($meal['noOfMeal'] * $mealRate, 0) . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No meal records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <i class="fa fa-history"></i> Recent Payments (Last 10)
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if($recentPayments && !is_string($recentPayments) && !is_bool($recentPayments) && mysqli_num_rows($recentPayments) > 0) {
                                    while($payment = mysqli_fetch_assoc($recentPayments)) {
                                        echo "<tr>";
                                        echo "<td>" . date('d M Y', strtotime($payment['paymentDate'])) . "</td>";
                                        echo "<td>" . $payment['paymentType'] . "</td>";
                                        echo "<td>PKR " . number_format($payment['amount'], 0) . "</td>";
                                        echo "<td class='" . ($payment['status'] == 'P' ? 'status-paid' : 'status-due') . "'>" . ($payment['status'] == 'P' ? 'Paid' : 'Due') . "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>No payment records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notice Board -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-bell"></i> Notice Board
                </div>
                <div class="panel-body">
                    <div id="accordion" class="panel-group">
                        <?php
                        if($notices && !is_string($notices) && !is_bool($notices) && mysqli_num_rows($notices) > 0) {
                            while($row = mysqli_fetch_assoc($notices)) {
                                echo '<div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" href="#notice'.$row['serial'].'">
                                                <i class="fa fa-file-text-o"></i> ' . $row['title'] . '
                                                <small class="pull-right">' . $row['date'] . '</small>
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="notice'.$row['serial'].'" class="panel-collapse collapse">
                                        <div class="panel-body">' . $row['description'] . '</div>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo '<div class="alert alert-info">No notices available</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar -->
    <div class="row">
        <div class="col-md-12">
            <div class="custom-calendar-wrap">
                <div id="custom-inner" class="custom-inner">
                    <div class="custom-header clearfix">
                        <nav>
                            <span id="custom-prev" class="custom-prev"></span>
                            <span id="custom-next" class="custom-next"></span>
                        </nav>
                        <h2 id="custom-month" class="custom-month"></h2>
                        <h2 id="custom-year" class="custom-year"></h2>
                    </div>
                    <div id="calendar" class="fc-calendar-container"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('./footer.php'); ?>

<script>
$(function() {
    var transEndEventNames = {
            'WebkitTransition' : 'webkitTransitionEnd',
            'MozTransition' : 'transitionend',
            'OTransition' : 'oTransitionEnd',
            'msTransition' : 'MSTransitionEnd',
            'transition' : 'transitionend'
        },
        transEndEventName = transEndEventNames[ Modernizr.prefixed( 'transition' ) ],
        $wrapper = $( '#custom-inner' ),
        $calendar = $( '#calendar' ),
        cal = $calendar.calendario( {
            onDayClick : function( $el, $contentEl, dateProperties ) {
                if( $contentEl.length > 0 ) {
                    showEvents( $contentEl, dateProperties );
                }
            },
            caldata : codropsEvents,
            displayWeekAbbr : true
        } ),
        $month = $( '#custom-month' ).html( cal.getMonthName() ),
        $year = $( '#custom-year' ).html( cal.getYear() );

    $( '#custom-next' ).on( 'click', function() {
        cal.gotoNextMonth( updateMonthYear );
    } );
    $( '#custom-prev' ).on( 'click', function() {
        cal.gotoPreviousMonth( updateMonthYear );
    } );

    function updateMonthYear() {
        $month.html( cal.getMonthName() );
        $year.html( cal.getYear() );
    }

    function showEvents( $contentEl, dateProperties ) {
        hideEvents();
        var $events = $( '<div id="custom-content-reveal" class="custom-content-reveal"><h4>Events for ' + dateProperties.monthname + ' ' + dateProperties.day + ', ' + dateProperties.year + '</h4></div>' ),
            $close = $( '<span class="custom-content-close"></span>' ).on( 'click', hideEvents );
        $events.append( $contentEl.html() , $close ).insertAfter( $wrapper );
        setTimeout( function() {
            $events.css( 'top', '0%' );
        }, 25 );
    }
    function hideEvents() {
        var $events = $( '#custom-content-reveal' );
        if( $events.length > 0 ) {
            $events.css( 'top', '100%' );
            Modernizr.csstransitions ? $events.on( transEndEventName, function() { $( this ).remove(); } ) : $events.remove();
        }
    }
});
</script>