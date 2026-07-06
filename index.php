<!DOCTYPE html>
<html lang="en">
<?php
require "layout/head.php";
require "include/conn.php";

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if calculation has been done
if (!isset($_SESSION['preferensi']) || !isset($_SESSION['ranking'])) {
    echo "<script>alert('Perhitungan preferensi belum dilakukan. Silahkan lakukan perhitungan terlebih dahulu.');
    window.location.href='preferensi.php';</script>";
    exit;
}

// Get data from session
$P = $_SESSION['preferensi'];
$ranking = $_SESSION['ranking'];

// Reorder data by ranking
$sorted_data = [];
$alt_names = [];

// Get all alternatives names first
$sql_alt = "SELECT id_alternative, name FROM saw_alternatives ORDER BY id_alternative";
$result_alt = $db->query($sql_alt);
if ($result_alt && $result_alt->num_rows > 0) {
    while ($row_alt = $result_alt->fetch_object()) {
        $alt_names[$row_alt->id_alternative] = $row_alt->name;
    }
}

// Sort by ranking value (1,2,3,...)
asort($ranking);

// Get category colors based on qualification
function getStatusColor($rank) {
    if ($rank <= 3) {
        return "success"; // Top priority - Green
    } elseif ($rank <= 7) {
        return "warning"; // Medium priority - Yellow
    } else {
        return "danger"; // Lower priority - Red
    }
}

function getStatusText($rank) {
    if ($rank <= 3) {
        return "Sangat Layak"; // Top priority
    } elseif ($rank <= 5) {
        return "Layak"; // Medium priority
    } else {
        return "Kurang Layak"; // Lower priority
    }
}

// Get the number of qualified recipients (customize as needed)
$qualified_count = 0;
foreach ($ranking as $id => $rank) {
    if ($rank <= 5) { // Assuming top 5 are qualified
        $qualified_count++;
    }
}
?>

<body>
    <div id="app">
        <?php require "layout/sidebar.php"; ?>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-heading">
                <h3>Dashboard</h3>
            </div>
            <div class="page-content">
                <!-- Stats Row -->
                <section class="row">
                    <div class="col-12 col-lg-9">
                        <div class="row">
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon purple mb-2">
                                                    <i class="bi bi-people-fill"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Total Calon</h6>
                                                <h6 class="font-extrabold mb-0"><?php echo count($ranking); ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon green mb-2">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Lolos Seleksi</h6>
                                                <h6 class="font-extrabold mb-0"><?php echo $qualified_count; ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon red mb-2">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Tidak Lolos</h6>
                                                <h6 class="font-extrabold mb-0"><?php echo count($ranking) - $qualified_count; ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon blue mb-2">
                                                    <i class="bi bi-graph-up"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Nilai Max+</h6>
                                                <h6 class="font-extrabold mb-0"><?php echo number_format(max($P), 3); ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-4 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                                <div class="stats-icon bg-warning mb-2">
                                                    <i class="bi bi-graph-down"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                                <h6 class="text-muted font-semibold">Nilai Min-</h6>
                                                <h6 class="font-extrabold mb-0"><?php echo number_format(min($P), 3); ?></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </section>

                <!-- Main Dashboard Content -->
                <section class="row">
                    <div class="col-12 col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h4>Daftar Penerima BLT</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-lg">
                                        <thead>
                                            <tr>
                                                <th>Ranking</th>
                                                <th>Alternatif</th>
                                                <th>Nilai</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $rank_no = 1;
                                            // Loop through sorted ranking
                                            foreach ($ranking as $id_alt => $rank) {
                                                $alt_name = isset($alt_names[$id_alt]) ? $alt_names[$id_alt] : "Alternatif " . $id_alt;
                                                $pref_value = isset($P[$id_alt]) ? number_format($P[$id_alt], 3) : "-";
                                                $status_color = getStatusColor($rank);
                                                $status_text = getStatusText($rank);
                                                
                                                echo "<tr>
                                                    <td class='col-1'>
                                                        <div class='d-flex align-items-center'>
                                                            <div class='avatar avatar-sm me-2'>
                                                                <div class='avatar-content bg-primary'>{$rank}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class='col-4'>
                                                        <p class='font-bold mb-0'>A{$id_alt} - {$alt_name}</p>
                                                    </td>
                                                    <td class='col-3'>
                                                        <p class='text-bold mb-0'>{$pref_value}</p>
                                                    </td>
                                                    <td class='col-3'>
                                                        <span class='badge bg-{$status_color}'>{$status_text}</span>
                                                    </td>
                                                </tr>";
                                                $rank_no++;
                                                
                                                // Limit the table to top 10 for better visibility
                                                if($rank_no > 10) {
                                                    break;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h4>Top 5 Penerima</h4>
                            </div>
                            <div class="card-body">
                                <?php
                                $counter = 0;
                                foreach ($ranking as $id_alt => $rank) {
                                    if ($counter >= 5) break; // Show only top 5
                                    
                                    $alt_name = isset($alt_names[$id_alt]) ? $alt_names[$id_alt] : "Alternatif " . $id_alt;
                                    $pref_value = isset($P[$id_alt]) ? $P[$id_alt] : 0;
                                    $percentage = min(round($pref_value * 100), 100); // Convert to percentage
                                    
                                    $status_color = getStatusColor($rank);
                                    
                                    echo "<div class='row mb-4'>
                                            <div class='col-12'>
                                                <div class='d-flex align-items-center'>
                                                    <div class='avatar avatar-md'>
                                                        <div class='avatar-content bg-{$status_color}'>{$rank}</div>
                                                    </div>
                                                    <div class='ms-3'>
                                                        <h6 class='mb-0'>{$alt_name}</h6>
                                                        <p class='text-small mb-0'>Nilai: " . number_format($pref_value, 3) . "</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class='col-12 mt-2'>
                                                <div class='progress progress-primary'>
                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-{$status_color}' 
                                                         role='progressbar' style='width: {$percentage}%' 
                                                         aria-valuenow='{$percentage}' aria-valuemin='0' aria-valuemax='100'>
                                                    </div>
                                                </div>
                                            </div>
                                          </div>";
                                    
                                    $counter++;
                                }
                                ?>
                            </div>
                        </div>
                        
                       
                    </div>
                </section>
            </div>
            
            <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p>2025 &copy; Sistem Pendukung Keputusan BLT</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <?php require "layout/js.php"; ?>
</body>

</html>