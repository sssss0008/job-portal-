<?php include '../header.php'; redirect_if_not_logged_in(); 
if($_SESSION['user']['role']!='client') header('Location: ../login.php');
$u = $_SESSION['user'];
?>
<h1 class="mb-4">Client Dashboard - <?php echo $u['name']; ?></h1>

<div class="row mb-5">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Jobs</h5>
                <h2><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM jobs WHERE client_id=".$u['id'])); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Awarded</h5>
                <h2><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM jobs WHERE client_id=".$u['id']." AND status='awarded'")); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <a href="../jobs/post_job.php" class="btn btn-lg btn-warning w-100 h-100 d-flex align-items-center justify-content-center shadow">
            <i class="fas fa-plus-circle fa-3x"></i><span class="ms-3 fs-4">Post New Job</span>
        </a>
    </div>
</div>

<h2>My Posted Jobs</h2>
<div class="row">
<?php
$jobs = mysqli_query($conn, "SELECT * FROM jobs WHERE client_id=".$u['id']." ORDER BY created_at DESC");
while($j = mysqli_fetch_assoc($jobs)){ ?>
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5><?php echo $j['title']; ?></h5>
                <p>Budget: Rs. <?php echo number_format($j['budget']); ?> | Status: <span class="badge bg-<?php echo $j['status']=='open'?'success':'warning'; ?>"><?php echo ucfirst($j['status']); ?></span></p>
                <a href="../jobs/job_details.php?id=<?php echo $j['id']; ?>" class="btn btn-sm btn-primary">View Bids</a>
            </div>
        </div>
    </div>
<?php } ?>
</div>
<?php include '../footer.php'; ?>