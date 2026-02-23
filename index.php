<?php
/**
 * Electricity Calculator - Junior Assignment
 * Author: Lukman Norhakim
 */

/**
 * 1. LOGIC SECTION
 * Calculates hourly energy and cost based on inputs
 */
function calculateElectricity($voltage, $current, $rate) {
    // Power (Wh) = Voltage (V) * Current (A)
    $powerWh = $voltage * $current;
    
    // Power (kW) = Wh / 1000
    $powerKw = $powerWh / 1000; 
    
    $hourlyData = [];
    // Generate data for 24 hours
    for ($h = 1; $h <= 24; $h++) {
        $energyKwh = $powerKw * $h;
        
        // Total = Energy(kWh) * (current rate / 100)
        $totalCharge = $energyKwh * ($rate / 100);
        
        $hourlyData[] = [
            'hour' => $h,
            'energy' => $energyKwh,
            'total' => $totalCharge
        ];
    }
    return $hourlyData;
}

// Initialize variables to prevent "undefined variable" errors
$results = null;
$inputs = ['v' => '', 'a' => '', 'r' => ''];

/**
 * 2. CONTROLLER SECTION
 * Listens for the POST request from the form
 */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['calculate'])) {
    // Sanitize and store inputs
    $inputs['v'] = floatval($_POST['voltage']);
    $inputs['a'] = floatval($_POST['current']);
    $inputs['r'] = floatval($_POST['rate']);
    
    // Perform calculation
    $results = calculateElectricity($inputs['v'], $inputs['a'], $inputs['r']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0">Electricity Calculator</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Voltage (V)</label>
                            <input type="number" step="0.01" name="voltage" class="form-control" 
                                   placeholder="e.g. 230" value="<?php echo htmlspecialchars($inputs['v']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current (A)</label>
                            <input type="number" step="0.01" name="current" class="form-control" 
                                   placeholder="e.g. 0.5" value="<?php echo htmlspecialchars($inputs['a']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Rate (sen/kWh)</label>
                            <input type="number" step="0.01" name="rate" class="form-control" 
                                   placeholder="e.g. 21.80" value="<?php echo htmlspecialchars($inputs['r']); ?>" required>
                        </div>
                        <button type="submit" name="calculate" class="btn btn-primary w-100 py-2">
                            Calculate Now
                        </button>
                    </form>
                </div>
            </div>

            <?php if ($results): ?>
                <div class="alert alert-info shadow-sm mb-4 text-center">
                    <p class="mb-1"><strong>Calculated Settings:</strong></p>
                    <span><?php echo $inputs['v']; ?> V | <?php echo $inputs['a']; ?> A | <?php echo $inputs['r']; ?> sen/kWh</span>
                </div>

                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-hover bg-white mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">Hour</th>
                                <th class="text-center">Energy (kWh)</th>
                                <th class="text-center">Total (RM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $row): ?>
                            <tr>
                                <td class="text-center"><?php echo $row['hour']; ?></td>
                                <td class="text-center"><?php echo number_format($row['energy'], 5); ?></td>
                                <td class="text-center fw-bold text-success">
                                    <?php echo number_format($row['total'], 2); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>

<footer class="text-center mt-5 text-muted pb-5">
    <small>&copy; 2026 Junior Assignment - Built by Lukman Norhakim</small>
</footer>

</body>
</html>