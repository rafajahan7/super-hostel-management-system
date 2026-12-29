<?php

require_once __DIR__ . "/../models/AdminComplaint.php";

$complaints = getAllComplaints();
$totalComplaints = getTotalComplaints();
$unresolvedComplaints = getUnresolvedComplaints();
$resolvedComplaints = getResolvedComplaints();
$unresolvedComplaintList = getUnresolvedComplaintList();

?>