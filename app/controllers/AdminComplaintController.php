<?php

require_once __DIR__ . "/../models/AdminComplaint.php";
require_once __DIR__ . "/../models/User.php";

if (isset($_POST['assign_complaint']) && !empty($_POST['staff'])) {
    assignComplaint((int) $_POST['complaint_id'], $_POST['staff']);
}
$staffList = getAllStaff();

$complaints = getAllComplaints();
$totalComplaints = getTotalComplaints();
$unresolvedComplaints = getUnresolvedComplaints();
$resolvedComplaints = getResolvedComplaints();
$unresolvedComplaintList = getUnresolvedComplaintList();

?>