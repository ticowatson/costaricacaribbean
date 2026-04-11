<?php
// admin/subscription_helpers.php

function log_subscription_history(
    mysqli $conn,
    int $subscription_id,
    string $action,
    ?string $old_status,
    ?string $new_status,
    ?string $old_billing_status,
    ?string $new_billing_status,
    ?string $old_next_due,
    ?string $new_next_due,
    ?string $note,
    ?int $admin_id
) {
    // Get business_id from subscription
    $bizId = null;
    $sqlBiz = "SELECT business_id FROM business_subscriptions WHERE id = ? LIMIT 1";
    if ($stmt = $conn->prepare($sqlBiz)) {
        $stmt->bind_param("i", $subscription_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            $bizId = (int)$row['business_id'];
        }
        $stmt->close();
    }

    if (!$bizId) {
        return; // nothing to log if we can't resolve business
    }

    $sql = "
        INSERT INTO business_subscription_history
            (business_id, subscription_id, action,
             old_status, new_status,
             old_billing_status, new_billing_status,
             old_next_due_date, new_next_due_date,
             note, admin_id, created_at)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param(
            "iissssssssi",
            $bizId,
            $subscription_id,
            $action,
            $old_status,
            $new_status,
            $old_billing_status,
            $new_billing_status,
            $old_next_due,
            $new_next_due,
            $note,
            $admin_id
        );
        $stmt->execute();
        $stmt->close();
    }
}
