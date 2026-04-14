<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// admin/save_business.php
session_start();
if (!isset($_SESSION['admin_user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_businesses.php");
    exit;
}

$id               = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$user_id          = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0; // current owner when editing
$existing_user_id = isset($_POST['existing_user_id']) ? (int)$_POST['existing_user_id'] : 0;

// Owner (user) fields coming from the modal
// Owner (user) fields coming from the modal
$owner_name  = trim($_POST['owner_name'] ?? '');
$owner_phone = trim($_POST['owner_phone'] ?? '');

$owner_email = trim($_POST['owner_email'] ?? '');
$owner_email = ($owner_email === '') ? null : $owner_email;

$email = trim($_POST['email'] ?? '');
$email = ($email === '') ? null : $email;

// Business fields
$name = trim($_POST['name'] ?? '');
$type = trim($_POST['type'] ?? 'activity');

if ($owner_name === '' || $name === '') {
    $msg = urlencode("Owner name and Business name are required.");
    header("Location: admin_businesses.php?msg={$msg}");
    exit;
}


// Optional business fields
$display_name = trim($_POST['display_name'] ?? '');
$whatsapp     = trim($_POST['whatsapp'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$website      = trim($_POST['website'] ?? '');
$instagram    = trim($_POST['instagram'] ?? '');
$facebook     = trim($_POST['facebook'] ?? '');
$address      = trim($_POST['address'] ?? '');
$description  = trim($_POST['description'] ?? '');
$plan         = trim($_POST['plan'] ?? 'basic'); // puedes ignorar esto más adelante si solo usas subscription_plans
$status       = trim($_POST['status'] ?? 'active');
$notes        = trim($_POST['notes'] ?? '');
$beach_id     = isset($_POST['beach_id']) && $_POST['beach_id'] !== '' ? (int)$_POST['beach_id'] : null;

// ---------------------------------------------------------------------
// 0) Campos de suscripción que vienen del formulario
// ---------------------------------------------------------------------
$sub_plan_id  = isset($_POST['subscription_plan_id']) ? (int)$_POST['subscription_plan_id'] : 0;
$sub_trial    = trim($_POST['subscription_trial_end_date'] ?? '');
$sub_price    = trim($_POST['subscription_price_month'] ?? '');
$sub_notes    = trim($_POST['subscription_notes'] ?? '');

// Normalizamos fechas: si viene "YYYY-MM-DDTHH:MM" lo convertimos a "YYYY-MM-DD"
if ($sub_trial !== '') {
    if (strlen($sub_trial) > 10) {
        $sub_trial = substr($sub_trial, 0, 10);
    }
}

// price_month puede ser NULL => usamos default del plan si está vacío
$sub_price_val = ($sub_price !== '') ? $sub_price : null;

// ---------------------------------------------------------------------
// 1) Decidir qué user usar (existente vs nuevo) y asegurarnos de tener uno
// ---------------------------------------------------------------------

// Si estamos CREANDO un business nuevo y se seleccionó un user existente
if ($id === 0 && $existing_user_id > 0) {
    $user_id = $existing_user_id;
}

// Si no hay user_id a este punto, creamos un nuevo usuario
if ($user_id <= 0) {
    $userWhatsapp  = $whatsapp;
    $userPhone     = $phone;
    $role          = 'business_owner';
    $userStatus    = 'active';
    $country       = 'CR';
    $language      = 'es';
    $userNotes     = 'Created from business admin on ' . date('Y-m-d H:i:s');

    // Password temporal random
    $tempPassword  = bin2hex(random_bytes(4)); // 8 chars
    $passwordHash  = password_hash($tempPassword, PASSWORD_DEFAULT);

    $sqlUser = "
        INSERT INTO users
            (name, email, whatsapp, phone, password_hash,
             role, status, country, language, notes, created_at)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ";

    $stmtUser = $conn->prepare($sqlUser);
    if (!$stmtUser) {
        die("Prepare user failed: " . htmlspecialchars($conn->error));
    }

    $stmtUser->bind_param(
        "ssssssssss",
        $owner_name,
        $owner_email,
        $userWhatsapp,
        $userPhone,
        $passwordHash,
        $role,
        $userStatus,
        $country,
        $language,
        $userNotes
    );

   
    
    if (!$stmtUser->execute()) {
        $err = htmlspecialchars($stmtUser->error);
        $stmtUser->close();
        die("Execute user failed: " . $err);
        
    }
if (!$name) {
  die("Missing business name");
}
    $user_id = $stmtUser->insert_id;
    $stmtUser->close();

} else {
    // Ya tenemos user_id → actualizar datos básicos del user
    $sqlUserUpd = "
        UPDATE users
        SET
            name       = ?,
            email      = ?,
            whatsapp   = ?,
            phone      = ?,
            updated_at = NOW()
        WHERE id = ?
    ";

    $stmtUserUpd = $conn->prepare($sqlUserUpd);
    if ($stmtUserUpd) {
        $stmtUserUpd->bind_param(
            "ssssi",
            $owner_name,
            $owner_email,
            $whatsapp,
            $phone,
            $user_id
        );
        $stmtUserUpd->execute();
        $stmtUserUpd->close();
    }
}

// ---------------------------------------------------------------------
// 2) Insert o update del BUSINESS
// ---------------------------------------------------------------------
$business_id = 0;

if ($id > 0) {
    // UPDATE
    $sql = "
        UPDATE businesses
        SET
            user_id      = ?,
            name         = ?,
            display_name = ?,
            whatsapp     = ?,
            phone        = ?,
            email        = ?,
            website      = ?,
            instagram    = ?,
            facebook     = ?,
            address      = ?,
            type         = ?,
            beach_id     = ?,
            description  = ?,
            plan         = ?,
            status       = ?,
            notes        = ?
        WHERE id = ?
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare business update failed: " . htmlspecialchars($conn->error));
    }

    // Types: i s s s s s s s s s s i s s s s i
    $stmt->bind_param(
        "issssssssssissssi",
        $user_id,
        $name,
        $display_name,
        $whatsapp,
        $phone,
        $email,
        $website,
        $instagram,
        $facebook,
        $address,
        $type,
        $beach_id,
        $description,
        $plan,
        $status,
        $notes,
        $id
    );

    if (!$stmt->execute()) {
        $err = htmlspecialchars($stmt->error);
        $stmt->close();
        die("Execute business update failed: " . $err);
    }

    $business_id = $id;
    $stmt->close();
    $msg = "Business updated successfully.";

} else {
    // INSERT
    $sql = "
        INSERT INTO businesses
            (user_id, name, display_name, whatsapp, phone, email,
             website, instagram, facebook, address, type, beach_id,
             description, plan, status, notes, created_at)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare business insert failed: " . htmlspecialchars($conn->error));
    }

    // Types: i s s s s s s s s s s i s s s s
    $stmt->bind_param(
        "issssssssssissss",
        $user_id,
        $name,
        $display_name,
        $whatsapp,
        $phone,
        $email,
        $website,
        $instagram,
        $facebook,
        $address,
        $type,
        $beach_id,
        $description,
        $plan,
        $status,
        $notes
    );

    if (!$stmt->execute()) {
        $err = htmlspecialchars($stmt->error);
        $stmt->close();
        die("Execute business insert failed: " . $err);
    }

    $business_id = $stmt->insert_id;
    $stmt->close();
    $msg = "Business created successfully.";
}

// ---------------------------------------------------------------------
// ---------------------------------------------------------------------
// 3) Upsert en business_subscriptions (solo si se eligió un plan)
// ---------------------------------------------------------------------
if ($business_id > 0 && $sub_plan_id > 0) {

    // 3.1 Obtener datos del plan
    $plan_vertical      = null;
    $plan_default_price = null;

    $sqlPlan = "
        SELECT vertical, default_price_month
        FROM subscription_plans
        WHERE id = ? AND is_active = 1
        LIMIT 1
    ";
    $stmtPlan = $conn->prepare($sqlPlan);
    if (!$stmtPlan) {
        die("Prepare plan failed: " . htmlspecialchars($conn->error));
    }
    $stmtPlan->bind_param("i", $sub_plan_id);
    $stmtPlan->execute();
    $resPlan = $stmtPlan->get_result();
    if ($resPlan && $rowPlan = $resPlan->fetch_assoc()) {
        $plan_vertical      = $rowPlan['vertical'];
        $plan_default_price = $rowPlan['default_price_month'];
    }
    $stmtPlan->close();

    // 3.2 Decidir vertical (cuidando 'mixed' → 'multi')
    if ($plan_vertical === 'multi' || $plan_vertical === null) {
        if ($type === 'mixed') {
            $sub_vertical = 'multi';
        } else {
            $sub_vertical = $type;   // restaurant / activity / service
        }
    } else {
        $sub_vertical = $plan_vertical;  // restaurant / activity / service / multi
    }

    // 3.3 Precio: override o default del plan
    if ($sub_price_val === null && $plan_default_price !== null) {
        $sub_price_val = $plan_default_price;
    }

    // 3.4 Status según si hay trial
    $sub_status = ($sub_trial !== '') ? 'trial' : 'active';

    // 3.5 Buscar si ya hay una subscripción para este business
    $sub_id = null;
    $sqlFindSub = "
        SELECT id
        FROM business_subscriptions
        WHERE business_id = ?
        ORDER BY id DESC
        LIMIT 1
    ";
    $stmtFind = $conn->prepare($sqlFindSub);
    if (!$stmtFind) {
        die("Prepare find sub failed: " . htmlspecialchars($conn->error));
    }
    $stmtFind->bind_param("i", $business_id);
    $stmtFind->execute();
    $resFind = $stmtFind->get_result();
    if ($resFind && $rowSub = $resFind->fetch_assoc()) {
        $sub_id = (int)$rowSub['id'];
    }
    $stmtFind->close();

    // 3.6 Normalizar valores NULL
    $trial_for_db = ($sub_trial !== '')        ? $sub_trial           : null;
    $price_for_db = ($sub_price_val !== null)  ? (string)$sub_price_val : null;
    $notes_for_db = ($sub_notes !== '')        ? $sub_notes           : null;

    // 3.7 UPDATE o INSERT
    if ($sub_id) {
        // UPDATE existente
        $sqlUpdSub = "
            UPDATE business_subscriptions
            SET
                plan_id        = ?,
                vertical       = ?,
                status         = ?,
                trial_end_date = ?,
                price_month    = ?,
                notes          = ?
            WHERE id = ?
        ";
        $stmtUpd = $conn->prepare($sqlUpdSub);
        if (!$stmtUpd) {
            die("Prepare sub update failed: " . htmlspecialchars($conn->error));
        }
        $stmtUpd->bind_param(
            "isssssi",
            $sub_plan_id,
            $sub_vertical,
            $sub_status,
            $trial_for_db,
            $price_for_db,
            $notes_for_db,
            $sub_id
        );
        if (!$stmtUpd->execute()) {
            $err = htmlspecialchars($stmtUpd->error);
            $stmtUpd->close();
            die("Execute sub update failed: " . $err);
        }
        $stmtUpd->close();

    } else {
        // INSERT nueva suscripción
        $start_date = date('Y-m-d');
        $end_date   = null;

        $sqlInsSub = "
            INSERT INTO business_subscriptions
                (business_id, plan_id, vertical, status, start_date,
                 end_date, trial_end_date, price_month, notes, created_at)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ";
        $stmtIns = $conn->prepare($sqlInsSub);
        if (!$stmtIns) {
            die("Prepare sub insert failed: " . htmlspecialchars($conn->error));
        }
        $stmtIns->bind_param(
            "iisssssss",
            $business_id,
            $sub_plan_id,
            $sub_vertical,
            $sub_status,
            $start_date,
            $end_date,
            $trial_for_db,
            $price_for_db,
            $notes_for_db
        );
        if (!$stmtIns->execute()) {
            $err = htmlspecialchars($stmtIns->error);
            $stmtIns->close();
            die("Execute sub insert failed: " . $err);
        }
        $stmtIns->close();
    }
}



// ---------------------------------------------------------------------
// 4) Redirigir de vuelta al listado
// ---------------------------------------------------------------------
header("Location: admin_businesses.php?msg=" . urlencode($msg));
exit;
