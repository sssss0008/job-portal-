<?php include '../header.php'; 
$job_id = $_GET['id'];
$job = mysqli_fetch_assoc(mysqli_query($conn, "SELECT j.*, u.name FROM jobs j JOIN users u ON j.client_id=u.id WHERE j.id=$job_id"));
?>
<h1><?php echo $job['title']; ?></h1>
<?php if($job['image']) echo "<img src='../uploads/".$job['image']."' width='400' style='border-radius:15px;'>"; ?>
<p><strong>Budget:</strong> Rs. <?php echo number_format($job['budget']); ?></p>
<p><strong>Category:</strong> <?php echo $job['category']; ?></p>
<p><strong>Posted by:</strong> <?php echo $job['name']; ?></p>
<p><?php echo nl2br($job['description']); ?></p>
<hr>
<?php include '../bids/place_bid.php'; ?>
<h2>Bids</h2>
<?php
$bids = mysqli_query($conn, "SELECT b.*, u.name FROM bids b JOIN users u ON b.freelancer_id=u.id WHERE job_id=$job_id");
while($b = mysqli_fetch_assoc($bids)){
    echo "<div class='job-card'>
        <b>".$b['name']."</b>: Rs.".$b['amount']."<br>
        <i>".$b['proposal']."</i><br>";
    if(isset($_SESSION['user']) && $_SESSION['user']['id']==$job['client_id'] && $b['status']=='pending'){
        echo "<a href='../payments/pay_esewa.php?bid=".$b['id']."' class='btn'>Pay via eSewa</a>";
    }
    echo "</div>";
}
?>
<?php include '../footer.php'; ?>