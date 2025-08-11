<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../vendor/autoload.php';

use SLWDC\NICParser\Parser;
use SLWDC\NICParser\Builder;
use SLWDC\NICParser\Exception\InvalidArgumentException;
use SLWDC\NICParser\Exception\BadMethodCallException;

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['action'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

try {
    switch ($input['action']) {
        case 'parse':
            if (!isset($input['nic']) || empty($input['nic'])) {
                echo json_encode(['success' => false, 'error' => 'NIC number is required']);
                exit;
            }

            $parser = new Parser($input['nic']);
            
            $result = [
                'success' => true,
                'data' => [
                    'birthday' => $parser->getBirthday()->format('Y-m-d'),
                    'gender' => $parser->getGender(),
                    'serial' => $parser->getSerialNumber(),
                    'format' => $parser->getFormat()
                ]
            ];
            
            echo json_encode($result);
            break;

        case 'build':
            $requiredFields = ['year', 'month', 'day', 'gender', 'serial'];
            foreach ($requiredFields as $field) {
                if (!isset($input[$field]) || $input[$field] === '') {
                    echo json_encode(['success' => false, 'error' => "Field '$field' is required"]);
                    exit;
                }
            }

            // Validate input
            $year = (int)$input['year'];
            $month = (int)$input['month'];
            $day = (int)$input['day'];
            $gender = $input['gender'];
            $serial = $input['serial'];

            if ($year < 1900 || $year > 2100) {
                echo json_encode(['success' => false, 'error' => 'Year must be between 1900 and 2100']);
                exit;
            }

            if ($month < 1 || $month > 12) {
                echo json_encode(['success' => false, 'error' => 'Month must be between 1 and 12']);
                exit;
            }

            if ($day < 1 || $day > 31) {
                echo json_encode(['success' => false, 'error' => 'Day must be between 1 and 31']);
                exit;
            }

            if (!in_array($gender, ['M', 'F'])) {
                echo json_encode(['success' => false, 'error' => 'Gender must be M or F']);
                exit;
            }

            if (!preg_match('/^\d{4,5}$/', $serial)) {
                echo json_encode(['success' => false, 'error' => 'Serial number must be 4-5 digits']);
                exit;
            }

            // Create birthday
            $birthday = new DateTime();
            $birthday->setDate($year, $month, $day);
            $birthday->setTime(0, 0);

            // Validate date
            if ($birthday->format('Y-m-d') !== sprintf('%04d-%02d-%02d', $year, $month, $day)) {
                echo json_encode(['success' => false, 'error' => 'Invalid date']);
                exit;
            }

            $builder = new Builder();
            $builder->setBirthday($birthday)
                   ->setGender($gender)
                   ->setSerialNumber($serial);

            $nic = $builder->getNumber();

            $result = [
                'success' => true,
                'data' => [
                    'nic' => $nic
                ]
            ];

            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
            break;
    }

} catch (InvalidArgumentException $e) {
    echo json_encode([
        'success' => false, 
        'error' => $e->getMessage(),
        'code' => $e->getCode()
    ]);
} catch (BadMethodCallException $e) {
    echo json_encode([
        'success' => false, 
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'error' => 'An unexpected error occurred: ' . $e->getMessage()
    ]);
}
?>
