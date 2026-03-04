<?php
+if (! function_exists('user_has_permission')) {
+    function user_has_permission(string $permName): bool
+    {
+        $session = session();
+        $user = $session->get('user');
+        if (!$user || !isset($user['role_id'])) return false;
+        $roleId = (int)$user['role_id'];
+
+        $db = \Config\Database::connect();
+        $builder = $db->table('role_permissions rp')
+            ->select('rp.permission_id')
+            ->join('permissions p', 'p.id = rp.permission_id')
+            ->where('rp.role_id', $roleId)
+            ->where('p.name', $permName);
+        $row = $builder->get()->getRowArray();
+        return $row ? true : false;
+    }
+}
+
*** End Patch