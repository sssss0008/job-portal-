<?php include '../config.php';
$bid_id = $_GET['bid'];
$bid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bids WHERE id=$bid_id"));
$amount = $bid['amount'];
$tx_uuid = "KAMP-".time()."-".$bid_id;

$message = "total_amount=$amount,transaction_uuid=$tx_uuid,product_code=".ESEWA_PRODUCT_CODE;
$signature = base64_encode(hash_hmac('sha256', $message, ESEWA_SECRET_KEY, true));

mysqli_query($conn, "INSERT INTO payments (bid_id,transaction_uuid,amount,status) VALUES ($bid_id,'$tx_uuid',$amount,'pending')");
?>
<form action="<?php echo ESEWA_URL; ?>" method="POST" id="esewa">
    <input type="hidden" name="amount" value="<?php echo $amount; ?>">
    <input type="hidden" name="total_amount" value="<?php echo $amount; ?>">
    <input type="hidden" name="transaction_uuid" value="<?php echo $tx_uuid; ?>">
    <input type="hidden" name="product_code" value="<?php echo ESEWA_PRODUCT_CODE; ?>">
    <input type="hidden" name="success_url" value="<?php echo SUCCESS_URL; ?>">
    <input type="hidden" name="failure_url" value="<?php echo FAILURE_URL; ?>">
    <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
    <input type="hidden" name="signature" value="<?php echo $signature; ?>">
</form>
<script>document.getElementById('esewa').submit();</script>