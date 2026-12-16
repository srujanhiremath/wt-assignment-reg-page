<?php
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$fields = [
    'name' => 'Full Name',
    'email' => 'Email',
    'phone' => 'Phone',
    'dob' => 'Date of Birth',
    'gender' => 'Gender',
    'course' => 'Course',
    'address' => 'Address',
];

$data = [];
$errors = [];

// Read and check every field on the server
foreach ($fields as $key => $label) {
    $value = $_POST[$key] ?? '';
    $data[$key] = is_string($value) ? trim($value) : '';
    if ($data[$key] === '') {
        $errors[] = "$label is required.";
    }
}

if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($data['phone'] !== '' && !preg_match('/^[0-9]{10}$/', $data['phone'])) {
    $errors[] = 'Phone number must have 10 digits.';
}

if ($errors) {
    http_response_code(422);
    echo '<div class="error">';
    foreach ($errors as $error) {
        echo '<p>' . htmlspecialchars($error) . '</p>';
    }
    echo '</div>';
    exit;
}
?>
<h2>Registration Successful</h2>
<p class="success">Thank you, <?= htmlspecialchars($data['name']) ?>. Your details are below.</p>
<table>
<?php foreach ($fields as $key => $label): ?>
  <tr>
    <th><?= $label ?></th>
    <td><?= nl2br(htmlspecialchars($data[$key])) ?></td>
  </tr>
<?php endforeach; ?>
</table>
<button type="button" id="again">Register another</button>
<button type="button" onclick="window.print()">Print</button>
