<?php
// ---------- the food table rows (used by the pages and by ajax/search_food.php) ----------
// $order_tables = null  -> read-only table (visitors)
// $order_tables = array -> every available dish gets an order form (customers)
function food_rows_html($foods, $order_tables = null) {
    $html = '';
    foreach ($foods as $f) {
        $html .= '<tr><td>' . h($f['name']) . '</td><td>' . h($f['category']) . '</td><td>' . money($f['price'])
              . '</td><td>' . (int)$f['prep_time'] . ' min</td><td><span class="badge ' . badge_class($f['status']) . '">'
              . h(ucfirst($f['status'])) . '</span></td>';
        if ($order_tables !== null) {
            $html .= '<td>';
            if ($f['status'] === 'unavailable') {
                $html .= 'Not available';
            } else {
                $html .= '<form method="POST" action="index.php?page=customer&amp;action=food_search" class="inline" data-validate novalidate>'
                      . '<input type="hidden" name="csrf_token" value="' . h(generate_csrf_token()) . '">'
                      . '<input type="hidden" name="action" value="order"><input type="hidden" name="food_id" value="' . (int)$f['id'] . '">'
                      . '<input type="number" name="quantity" value="1" min="1" max="20" data-rule="required number" data-low="1" data-high="20" style="width:60px"> '
                      . '<select name="table_no">';
                foreach ($order_tables as $t) {
                    $html .= '<option value="' . (int)$t['table_no'] . '">Table ' . (int)$t['table_no'] . '</option>';
                }
                $html .= '</select> <select name="method"><option value="cash">Cash</option><option value="card">Card</option>'
                      . '<option value="mobile_banking">Mobile banking</option></select> <button type="submit" class="small">Order</button></form>';
            }
            $html .= '</td>';
        }
        $html .= '</tr>';
    }
    if (empty($foods)) {
        $html = '<tr><td colspan="' . ($order_tables !== null ? 6 : 5) . '">No food found.</td></tr>';
    }
    return $html;
}
