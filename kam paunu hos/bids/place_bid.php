<?php 
if(isset($_SESSION['user']) && $_SESSION['user']['role']=='freelancer'){ 
    if(isset($_POST['bid'])){
        $amt = $_POST['amount'];
        $prop = $_POST['proposal'];
        $fid = $_SESSION['user']['id'];
        mysqli_query($conn, "INSERT INTO bids (job_id,freelancer_id,amount,proposal) VALUES ($job_id,$fid,$amt,'$prop')");
        echo "<p style='color:green;'>Bid placed successfully!</p>";
    }
?>
<div class="form-container">
    <h3>Place Your Bid</h3>
    <form method="POST">
        <input type="number" name="amount" placeholder="Your Bid (NPR)" required><br><br>
        <textarea name="proposal" placeholder="Why should client hire you?" required></textarea><br><br>
        <button name="bid">Place Bid</button>
    </form>
</div>
<?php } else { ?>
<p>Please <a href="../login.php">login as freelancer</a> to place a bid.</p>
<?php } ?>