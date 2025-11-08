<?php include '../config.php';
$data = $_GET['data'];
$decoded = json_decode(base64_decode($data), true);

$tx_uuid = $decoded['transaction_uuid'];
$status = $decoded['status'];
$ref_id = $decoded['ref_id'] ?? '';

if($status == 'COMPLETE'){
    mysqli_query($conn, "UPDATE payments SET status='success', ref_id='$ref_id' WHERE transaction_uuid='$tx_uuid'");
    $pay = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM payments WHERE transaction_uuid='$tx_uuid'"));
    $bid_id = $pay['bid_id'];
    mysqli_query($conn, "UPDATE bids SET status='paid' WHERE id=$bid_id");
    $job_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT job_id FROM bids WHERE id=$bid_id"))['job_id'];
    $freelancer_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT freelancer_id FROM bids WHERE id=$bid_id"))['freelancer_id'];
    mysqli_query($conn, "UPDATE jobs SET status='awarded', awarded_to=$freelancer_id WHERE id=$job_id");
    echo "<h1>PAYMENT SUCCESSFUL!</h1><p>Job Awarded! Ref ID: $ref_id</p>";
} else {
    echo "<h1>Payment Failed</h1>";
}
?>