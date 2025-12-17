<?php

// Token API Hospital
define('HOSPITAL_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1bmlxdWVfbmFtZSI6InJvb3QiLCJyb2xlIjoiU3lzdGVtYSIsImh0dHA6Ly9zY2hlbWFzLnhtbHNvYXAub3JnL3dzLzIwMDUvMDUvaWRlbnRpdHkvY2xhaW1zL3NpZCI6IjEiLCJuYmYiOjE3MTYyMjkyODIsImV4cCI6MjAzMTc2MjA4MiwiaWF0IjoxNzE2MjI5MjgyLCJpc3MiOiIqIiwiYXVkIjoiKiJ9.M7V7JRKpOmAz_JKmjhxTs0kmT53DtrVguRL6vR2kgJs');

// Base URL Hospital (testing o prod)
define('HOSPITAL_API_BASE', 'https://webservicesvr.hrsj.com.mx/test/api');

// Token ManyChat
define('MANYCHAT_TOKEN', '1953886:b7ac059d01e5414e606a646dd2b81c39');

// API ManyChat WhatsApp
define('MANYCHAT_API', 'https://api.manychat.com/whatsapp/sendText');

// Headers estándar
define('HEADERS', [
    'Content-Type: application/json',
    'Authorization: Bearer ' . HOSPITAL_TOKEN
]);