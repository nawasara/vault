<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Service Groups
    |--------------------------------------------------------------------------
    |
    | Definisi service yang credential-nya dikelola oleh Vault.
    | Setiap group punya label, icon, dan daftar field.
    | Set 'multi_instance' => true jika service punya banyak instance
    | (misal: 5 router MikroTik = 5 set credential berbeda).
    |
    */

    'groups' => [
        'keycloak' => [
            'label' => 'Keycloak SSO',
            'icon' => 'lucide-key-round',
            'test' => \Nawasara\Keycloak\Services\KeycloakClient::class.'@testConnection',
            'fields' => [
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://sso.kominfo.go.id'],
                'realm' => ['label' => 'Realm', 'type' => 'text', 'placeholder' => 'master'],
                'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
            ],
        ],

        // Realm warga (ponorogo-citizen) punya client admin sendiri, terpisah
        // dari realm pegawai. Group sendiri — bukan multi_instance — karena
        // keduanya beda siklus hidup, beda pemilik, dan beda tingkat risiko:
        // salah ambil kredensial jadi tidak mungkin, bukan sekadar tidak mudah.
        'keycloak-warga' => [
            'label' => 'Keycloak — Realm Warga',
            'icon' => 'lucide-users-round',
            'test' => \Nawasara\Keycloak\Services\KeycloakClient::class.'@testCitizenConnection',
            'fields' => [
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://kisara.ponorogo.go.id'],
                'realm' => ['label' => 'Realm', 'type' => 'text', 'placeholder' => 'ponorogo-citizen'],
                'client_id' => ['label' => 'Client ID', 'type' => 'text', 'placeholder' => 'nawasara-citizen-admin'],
                'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
            ],
        ],

        'cloudflare' => [
            'label' => 'Cloudflare',
            'icon' => 'lucide-cloud',
            'test' => \Nawasara\Cloudflare\Services\CloudflareClient::class.'@testConnection',
            'fields' => [
                'api_token' => ['label' => 'API Token', 'type' => 'password'],
                'account_id' => ['label' => 'Account ID', 'type' => 'text'],
            ],
        ],

        'proxmox' => [
            'label' => 'Proxmox VE',
            'icon' => 'lucide-server',
            'test' => \Nawasara\Proxmox\Services\ProxmoxClient::class.'@testConnection',
            'fields' => [
                'host' => ['label' => 'Host', 'type' => 'text', 'placeholder' => 'https://pve.kominfo.go.id:8006'],
                'token_id' => ['label' => 'Token ID', 'type' => 'text', 'placeholder' => 'user@pve!token-name'],
                'token_secret' => ['label' => 'Token Secret', 'type' => 'password'],
                'verify_ssl' => ['label' => 'Verify SSL', 'type' => 'select', 'options' => ['true' => 'Ya', 'false' => 'Tidak']],

                // ⚠️ Hanya untuk CONSOLE TEKS, dan hanya itu.
                //
                // Seluruh fitur lain memakai API token di atas. Console teks
                // tidak bisa: Proxmox menolak token di /access/ticket (401),
                // dan termproxy menjawab 500 bila dipanggil dengan token.
                // Endpoint itu menuntut tiket sesi, dan tiket sesi hanya
                // terbit dari username + kata sandi.
                //
                // Kosongkan bila console teks tidak dipakai — semua fitur lain
                // tetap berjalan tanpanya.
                //
                // Gunakan akun PVE dengan hak sekecil mungkin, bukan root@pam,
                // bila realm Anda memungkinkan. Kredensial ini membuka shell.
                'console_user' => ['label' => 'Console User (opsional)', 'type' => 'text', 'placeholder' => 'root@pam', 'optional' => true],
                'console_password' => ['label' => 'Console Password (opsional)', 'type' => 'password', 'optional' => true],

                // Console container untuk PIC lewat Akun Kisara. Akun PVE
                // terpisah dengan HANYA VM.Console di /vms (role
                // KisaraConsole): bisa membuka console container, ditolak
                // untuk shell node, konfigurasi, dan aksi daya. Jangan isi
                // dengan root@pam — akun ini dipakai dari halaman yang dapat
                // dibuka dari internet.
                'kisara_console_user' => ['label' => 'Kisara Console User (opsional)', 'type' => 'text', 'placeholder' => 'kisara-console@pve', 'optional' => true],
                'kisara_console_password' => ['label' => 'Kisara Console Password (opsional)', 'type' => 'password', 'optional' => true],
            ],
        ],

        'opnsense' => [
            'label' => 'OPNsense Firewall',
            'icon' => 'lucide-shield',
            'multi_instance' => true,
            'test' => \Nawasara\Opnsense\Services\OPNsenseClient::class.'@testConnection',
            'fields' => [
                'host' => ['label' => 'Host', 'type' => 'text', 'placeholder' => 'https://10.10.10.1:64443'],
                'api_key' => ['label' => 'API Key', 'type' => 'text'],
                'api_secret' => ['label' => 'API Secret', 'type' => 'password'],
                'verify_ssl' => ['label' => 'Verify SSL', 'type' => 'select', 'options' => ['false' => 'Tidak (self-signed)', 'true' => 'Ya']],
            ],
        ],

        'whm' => [
            'label' => 'WHM / cPanel',
            'icon' => 'lucide-hard-drive',
            'multi_instance' => true,
            'test' => \Nawasara\Whm\Services\WhmClient::class.'@testConnection',
            'fields' => [
                'host' => ['label' => 'Host', 'type' => 'text', 'placeholder' => 'https://whm.kominfo.go.id:2087'],
                'webmail_host' => ['label' => 'Webmail Public Host (opsional)', 'type' => 'text', 'placeholder' => 'https://webmail.kominfo.go.id:2096', 'optional' => true],
                'cpanel_host' => ['label' => 'cPanel Public Host (opsional)', 'type' => 'text', 'placeholder' => 'https://cpserv.kominfo.go.id:2083', 'optional' => true],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'api_token' => ['label' => 'API Token', 'type' => 'password'],
                'role' => ['label' => 'Server Role', 'type' => 'select', 'options' => [
                    'hosting' => 'Hosting (cPanel websites)',
                    'mail' => 'Mail (Email server)',
                    'both' => 'Both (multi-purpose)',
                ]],
                'ssh_host' => ['label' => 'SSH Host (opsional)', 'type' => 'text', 'placeholder' => 'kosongkan untuk pakai host WHM', 'optional' => true],
                'ssh_port' => ['label' => 'SSH Port', 'type' => 'text', 'placeholder' => '22', 'optional' => true],
                'ssh_user' => ['label' => 'SSH User', 'type' => 'text', 'placeholder' => 'root', 'optional' => true],
                'ssh_key' => ['label' => 'SSH Private Key (PEM)', 'type' => 'textarea', 'rows' => 8, 'placeholder' => "Tempel isi kunci privat OpenSSH lengkap,\ntermasuk baris BEGIN dan END.", 'optional' => true],
                // Not written as a literal key header on purpose: secret scanners
                // (remote-test.sh, pre-commit) flag "-----BEGIN ... PRIVATE KEY-----"
                // even in a placeholder, and this file ships with every checkout.
            ],
        ],

        'mikrotik' => [
            'label' => 'MikroTik Router',
            'icon' => 'lucide-router',
            'multi_instance' => true,
            'fields' => [
                'host' => ['label' => 'Host / IP', 'type' => 'text', 'placeholder' => '192.168.1.1'],
                'port' => ['label' => 'Port', 'type' => 'text', 'placeholder' => '8728'],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'password' => ['label' => 'Password', 'type' => 'password'],
            ],
        ],

        /*
        | MinIO — penyimpanan objek untuk berkas yang diunggah.
        |
        | SATU group, bukan multi_instance, meski dipakai banyak paket. Yang
        | disimpan di sini adalah kredensial SERVER-nya; nama bucket ditentukan
        | masing-masing paket lewat config-nya sendiri
        | (`nawasara-aspirations.storage.bucket`, dan seterusnya).
        |
        | Alasannya: satu server MinIO dengan banyak bucket hanya perlu satu
        | pasang kunci. Menjadikannya multi_instance berarti kunci yang sama
        | diketik ulang untuk setiap bucket, dan saat kuncinya dirotasi, satu
        | entri yang terlewat akan mematikan unggahan paket itu saja — gagal
        | sebagian, yang justru paling sulit disadari.
        |
        | Bila kelak tiap bucket perlu user MinIO sendiri (agar bocornya satu
        | kunci tidak membuka bucket lain), barulah multi_instance masuk akal.
        */
        'minio' => [
            'label' => 'MinIO (Penyimpanan Berkas)',
            'icon' => 'lucide-hard-drive',
            'test' => \Nawasara\Vault\Services\MinioTester::class.'@testConnection',
            'fields' => [
                'endpoint' => [
                    'label' => 'Endpoint',
                    'type' => 'text',
                    'placeholder' => 'https://minio.ponorogo.go.id',
                ],
                // Alamat yang dipakai MENYUSUN URL untuk pengguna, bila
                // berbeda dari alamat yang dipakai server menghubungi MinIO.
                //
                // Keduanya sering tidak sama: server memanggil MinIO lewat
                // jaringan dalam (mis. http://111.1.1.53:46417), sedangkan
                // ponsel warga hanya dapat menjangkau nama publiknya. Bila
                // dibiarkan kosong, URL foto dibuat dari `endpoint` — dan
                // ponsel warga tidak akan pernah dapat membukanya.
                'public_url' => [
                    'label' => 'URL Publik (bila berbeda dari Endpoint)',
                    'type' => 'text',
                    'placeholder' => 'https://minio.ponorogo.go.id',
                    'optional' => true,
                ],
                'access_key' => ['label' => 'Access Key', 'type' => 'text'],
                'secret_key' => ['label' => 'Secret Key', 'type' => 'password'],
                'region' => [
                    'label' => 'Region',
                    'type' => 'text',
                    'placeholder' => 'us-east-1',
                    'optional' => true,
                ],
                // Bucket bawaan untuk paket yang tidak menentukan sendiri.
                // Paket yang perlu bucket terpisah menyebutnya di config-nya.
                'bucket' => [
                    'label' => 'Bucket Bawaan',
                    'type' => 'text',
                    'placeholder' => 'nawasara',
                ],
            ],
        ],

        'teleport' => [
            'label' => 'Teleport (SSH SSO)',
            'icon' => 'lucide-server',
            'test' => \Nawasara\Teleport\Services\TeleportClient::class.'@testConnection',
            'fields' => [
                'bridge_url' => [
                    'label' => 'Bridge URL',
                    'type' => 'text',
                    'placeholder' => 'http://127.0.0.1:9181',
                ],
                'bridge_secret' => [
                    'label' => 'Bridge Secret (HMAC)',
                    'type' => 'password',
                    'placeholder' => 'shared 32-byte hex secret',
                ],
                'proxy_addr' => [
                    'label' => 'Teleport Proxy Address (display only)',
                    'type' => 'text',
                    'placeholder' => 'teleport.kominfo.go.id:443',
                    'optional' => true,
                ],
                'public_ws_url' => [
                    'label' => 'Public WebSocket Base URL',
                    'type' => 'text',
                    'placeholder' => 'wss://nawasara.kominfo.go.id/teleport-ws',
                    // Alamat yang dipakai BROWSER untuk buka terminal websocket.
                    // Beda dari bridge_url (server-to-server, Docker internal).
                    // Kosongkan kalau sidecar co-located & reachable langsung dari
                    // browser (dev). Isi kalau sidecar di network internal dan
                    // di-expose via reverse proxy / Cloudflare Tunnel dengan path.
                    'optional' => true,
                ],
            ],
        ],

        'uptime-kuma' => [
            'label' => 'Uptime Kuma',
            'icon' => 'lucide-activity',
            'fields' => [
                'url' => ['label' => 'URL', 'type' => 'text', 'placeholder' => 'https://status.kominfo.go.id'],
                'api_key' => ['label' => 'API Key', 'type' => 'password'],
            ],
        ],

        'telegram' => [
            'label' => 'Telegram Bot',
            'icon' => 'lucide-send',
            'test' => \Nawasara\Notification\Channels\TelegramChannel::class.'@testConnection',
            'fields' => [
                'bot_token' => ['label' => 'Bot Token', 'type' => 'password', 'placeholder' => '123456:ABC-DEF...'],
                'chat_id' => ['label' => 'Chat ID Grup', 'type' => 'text', 'placeholder' => '-1001234567890'],
                // Topik: id thread dari grup ber-Topics. Dibiarkan opsional
                // supaya Telegram tetap dapat dipakai pada grup biasa tanpa
                // Topics — pesannya cukup masuk ke aliran utama.
                'topic_kritis' => ['label' => 'Topik: Kritis', 'type' => 'text', 'placeholder' => '2', 'optional' => true],
                'topic_keamanan' => ['label' => 'Topik: Keamanan', 'type' => 'text', 'placeholder' => '3', 'optional' => true],
                'topic_sinkronisasi' => ['label' => 'Topik: Sinkronisasi', 'type' => 'text', 'placeholder' => '4', 'optional' => true],
                'topic_pengumuman' => ['label' => 'Topik: Pengumuman', 'type' => 'text', 'placeholder' => '5', 'optional' => true],

                // Dipisah dari Kritis setelah terbukti membanjirinya: 29 dari
                // 73 monitor sedang mati, dan peringatan yang benar-benar
                // jarang (agen keamanan mati, disk hampir habis) ikut
                // tenggelam di antaranya.
                'topic_ketersediaan' => ['label' => 'Topik: Ketersediaan', 'type' => 'text', 'placeholder' => '6', 'optional' => true],

                // WiFi publik terpisah dari layanan dalam: yang menanganinya
                // orang lain, dan matinya satu titik WiFi tidak menuntut
                // tindakan yang sama dengan matinya basis data.
                'topic_wifi' => ['label' => 'Topik: WiFi Publik', 'type' => 'text', 'placeholder' => '7', 'optional' => true],

                'topic_sertifikat' => ['label' => 'Topik: Sertifikat', 'type' => 'text', 'placeholder' => '8', 'optional' => true],

                // Judol, obat ilegal, defacement, webshell-penyisip konten.
                // Yang menangani pengelola situs OPD, bukan admin jaringan.
                'topic_konten' => ['label' => 'Topik: Spam & Konten Ilegal', 'type' => 'text', 'placeholder' => '9', 'optional' => true],
            ],
        ],

        // Push notification ke aplikasi warga Ponorogo Hub.
        //
        // Satu kolom saja: isi utuh berkas service account dari Firebase
        // (Project settings, Service accounts, Generate private key). Project
        // id dibaca dari dalam JSON itu, bukan diketik terpisah, karena dua
        // isian yang harus sama pada akhirnya akan berbeda.
        //
        // ⚠️ Bukan google-services.json. Berkas itu milik APLIKASI dan tidak
        // berisi kunci privat; menempelkannya di sini membuat tombol uji
        // menjawab "belum diisi".
        'fcm' => [
            'label' => 'Firebase Cloud Messaging',
            'icon' => 'lucide-bell-ring',
            'test' => \Nawasara\Notification\Channels\FcmChannel::class.'@testConnection',
            'fields' => [
                'service_account_json' => [
                    'label' => 'Service Account (JSON)',
                    'type' => 'textarea',
                    'rows' => 10,
                    'placeholder' => "{\n  \"type\": \"service_account\",\n  \"project_id\": \"...\",\n  \"private_key\": \"(kunci privat dari berkas JSON)\",\n  \"client_email\": \"...@....iam.gserviceaccount.com\"\n}",
                ],
            ],
            'multi_instance' => false,
        ],

        // Push notification aplikasi Kisara (ASN), project Firebase sendiri
        // `kisara-asn-ponorogo` (T-42), terpisah dari `fcm` milik Ponorogo Hub.
        // Isinya sama: berkas service account utuh dari project Kisara.
        // Jangan menempel kunci project Hub di sini: token aplikasi Kisara akan
        // ditolak SENDER_ID_MISMATCH dan terhapus sebagai token mati.
        'fcm-kisara' => [
            'label' => 'Firebase Cloud Messaging (Kisara)',
            'icon' => 'lucide-bell-ring',
            'test' => \Nawasara\AsnPortal\Services\KisaraApp\KisaraFcmChannel::class.'@testConnection',
            'fields' => [
                'service_account_json' => [
                    'label' => 'Service Account (JSON)',
                    'type' => 'textarea',
                    'rows' => 10,
                    'placeholder' => "{\n  \"type\": \"service_account\",\n  \"project_id\": \"kisara-asn-ponorogo\",\n  \"private_key\": \"(kunci privat dari berkas JSON)\",\n  \"client_email\": \"...@kisara-asn-ponorogo.iam.gserviceaccount.com\"\n}",
                ],
            ],
            'multi_instance' => false,
        ],

        // Esign Client Service BSrE (TTE): verifikasi PDF bertanda tangan dan
        // status akun TTE, dipakai Cek TTE di aplikasi Kisara dan Nawasara
        // (nawasara/asn-portal, FR-36..FR-38). Layanan ini ada di jaringan
        // internal Pemkab (http), Basic Auth. Isi URL tanpa /api/v2.
        'esign' => [
            'label' => 'Esign Client BSrE (TTE)',
            'icon' => 'lucide-file-signature',
            'test' => \Nawasara\AsnPortal\Services\Tte\EsignClient::class.'@testConnection',
            'fields' => [
                'url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'http://esign-client.internal:8080'],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'password' => ['label' => 'Password', 'type' => 'password'],
            ],
            'multi_instance' => false,
        ],

        'smtp' => [
            'label' => 'SMTP Email',
            'icon' => 'lucide-mail',
            'test' => \Nawasara\Notification\Channels\EmailChannel::class.'@testFromVault',
            'fields' => [
                'host' => ['label' => 'SMTP Host', 'type' => 'text', 'placeholder' => 'smtp.gmail.com'],
                'port' => ['label' => 'SMTP Port', 'type' => 'text', 'placeholder' => '587'],
                'encryption' => ['label' => 'Encryption', 'type' => 'select', 'options' => [
                    'tls' => 'TLS (587)',
                    'ssl' => 'SSL (465)',
                    'none' => 'None (25)',
                ]],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'password' => ['label' => 'Password', 'type' => 'password'],
                'from_address' => ['label' => 'From Address', 'type' => 'text', 'placeholder' => 'noreply@kominfo.go.id'],
                'from_name' => ['label' => 'From Name', 'type' => 'text', 'placeholder' => 'Nawasara Kominfo Ponorogo', 'optional' => true],
            ],
        ],

        // Pengirim email Akun Kisara (kode reset, kode verifikasi, peringatan
        // keamanan): kisara@ponorogo.go.id di server email dinas Ryder. Grup
        // terpisah dari `smtp` supaya email ke ASN tidak keluar dari akun
        // pengirim panel. Belum lengkap = email Akun Kisara memakai `smtp`.
        'smtp-kisara' => [
            'label' => 'SMTP Email Kisara',
            'icon' => 'lucide-mail',
            'test' => \Nawasara\Notification\Channels\EmailChannel::class.'@testKisaraFromVault',
            'fields' => [
                'host' => ['label' => 'SMTP Host', 'type' => 'text', 'placeholder' => 'ryder.ponorogo.go.id'],
                'port' => ['label' => 'SMTP Port', 'type' => 'text', 'placeholder' => '465'],
                'encryption' => ['label' => 'Encryption', 'type' => 'select', 'options' => [
                    'tls' => 'TLS (587)',
                    'ssl' => 'SSL (465)',
                    'none' => 'None (25)',
                ]],
                'username' => ['label' => 'Username', 'type' => 'text', 'placeholder' => 'kisara@ponorogo.go.id'],
                'password' => ['label' => 'Password', 'type' => 'password'],
                'from_address' => ['label' => 'From Address', 'type' => 'text', 'placeholder' => 'kisara@ponorogo.go.id'],
                'from_name' => ['label' => 'From Name', 'type' => 'text', 'placeholder' => 'Akun Kisara', 'optional' => true],
            ],
        ],

        'wazuh' => [
            'label' => 'Wazuh SIEM',
            'icon' => 'lucide-shield',
            'fields' => [
                'api_url' => ['label' => 'API URL', 'type' => 'text', 'placeholder' => 'https://wazuh.kominfo.go.id:55000'],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'password' => ['label' => 'Password', 'type' => 'password'],
            ],
        ],

        'sso' => [
            'label' => 'Single Sign-On (SSO)',
            'icon' => 'lucide-log-in',
            'test' => \Nawasara\Core\Services\SsoService::class.'@testConnection',
            'fields' => [
                'driver' => ['label' => 'Driver', 'type' => 'select', 'options' => [
                    'keycloak' => 'Keycloak',
                ]],
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://sso.kominfo.go.id'],
                'realm' => ['label' => 'Realm (Keycloak)', 'type' => 'text', 'placeholder' => 'master', 'optional' => true],
                'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
                'redirect_uri' => ['label' => 'Redirect URI', 'type' => 'text', 'placeholder' => 'https://nawasara.kominfo.go.id/sso/callback'],
            ],
        ],

        'zoom' => [
            'label' => 'Zoom',
            'icon' => 'lucide-video',
            'test' => \Nawasara\Zoom\Services\ZoomClient::class.'@testConnection',
            'fields' => [
                'account_id' => ['label' => 'Account ID', 'type' => 'text'],
                'client_id' => ['label' => 'Client ID', 'type' => 'text'],
                'client_secret' => ['label' => 'Client Secret', 'type' => 'password'],
            ],
        ],

        'whatsapp' => [
            'label' => 'WhatsApp Forwarder',
            'icon' => 'lucide-message-circle',
            'fields' => [
                'api_base' => ['label' => 'API Base URL', 'type' => 'text'],
                'api_key' => ['label' => 'API Key', 'type' => 'password'],
            ],
        ],

        'mail' => [
            'label' => 'Mail Server',
            'icon' => 'lucide-mail',
            'multi_instance' => true,
            'fields' => [
                'host' => ['label' => 'Host', 'type' => 'text'],
                'port' => ['label' => 'Port', 'type' => 'text', 'placeholder' => '993'],
                'username' => ['label' => 'Username', 'type' => 'text'],
                'password' => ['label' => 'Password', 'type' => 'password'],
            ],
        ],

        // Kisara Workspace: Nawasara's ADMIN connection to the Workspace
        // Nextcloud (provisioning, OPD folders, quotas). Workspace Web never
        // uses it; it acts as the employee with their own token.
        // base_url = internal address incl. /nc, e.g. http://10.1.1.37:8080/nc
        // (port 8080 only accepts 10.1.1.30, which is where Nawasara runs).
        'workspace' => [
            'label' => 'Kisara Workspace (Nextcloud)',
            'icon' => 'lucide-folder-open',
            'test' => \Nawasara\Workspace\Services\NextcloudAdminClient::class.'@testConnection',
            'fields' => [
                'base_url' => ['label' => 'Base URL Nextcloud (dengan /nc)', 'type' => 'text', 'placeholder' => 'http://10.1.1.37:8080/nc'],
                'admin_user' => ['label' => 'Akun admin', 'type' => 'text', 'placeholder' => 'kisara-admin'],
                'app_password' => ['label' => 'App password (bukan sandi login)', 'type' => 'password'],
            ],
            'multi_instance' => false,
        ],

        'database-monitor' => [
            'label' => 'Database Monitor',
            'icon' => 'lucide-database',
            'test' => \Nawasara\DatabaseMonitor\Services\MysqlConnection::class.'@testConnection',
            'fields' => [
                'host' => ['label' => 'Host', 'type' => 'text', 'placeholder' => 'mysql.kominfo.lan'],
                'port' => ['label' => 'Port', 'type' => 'text', 'placeholder' => '3306'],
                'database' => ['label' => 'Default DB (opsional, kosongkan untuk server-wide)', 'type' => 'text', 'placeholder' => '', 'optional' => true],
                'username' => ['label' => 'Username', 'type' => 'text', 'placeholder' => 'nawasara_monitor'],
                'password' => ['label' => 'Password', 'type' => 'password'],
                // Admin (Fase F) — credential terpisah dengan privilege CREATE/DROP database
                // + GRANT/REVOKE. KOSONGKAN kalau tidak pakai administration mode. Disimpan
                // sebagai field optional di group yang sama supaya operator lihat semua
                // konfigurasi satu tempat — bukan group terpisah yang gampang lupa.
                'admin_username' => ['label' => 'Admin Username (Fase F, opsional)', 'type' => 'text', 'placeholder' => 'nawasara_admin', 'optional' => true],
                'admin_password' => ['label' => 'Admin Password (Fase F, opsional)', 'type' => 'password', 'optional' => true],
            ],
        ],

        'job-vacancy' => [
            'label' => 'Lowongan Kerja (Rakaca)',
            'icon' => 'lucide-briefcase',
            'test' => \Nawasara\JobVacancy\Services\JobVacancyClient::class.'@testConnection',
            'fields' => [
                // Cukup asal domainnya. Jalur endpoint dibentuk paketnya sendiri
                // menjadi {base_url}/api/v1/loker/lokers; nama "loker" tetap
                // dipakai di sisi hulu meski paketnya sudah berbahasa Inggris.
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://rakaca.ponorogo.go.id'],
                'api_token' => ['label' => 'API Token', 'type' => 'password'],
            ],
        ],

        'pdam' => [
            'label' => 'PDAM (PUDAM Tirta Katong)',
            'icon' => 'lucide-droplets',
            // Diuji dengan nomor yang pasti tidak ada, supaya tombol Uji tidak
            // menarik nama dan alamat pelanggan sungguhan ke layar admin.
            'test' => \Nawasara\Pdam\Services\PdamClient::class.'@testConnection',
            'fields' => [
                // Cukup domainnya; jalur /api/kominfo/tagihan dibentuk paketnya.
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://pudamtirtakatong.com'],
                'api_key' => ['label' => 'API Key', 'type' => 'password'],
            ],
        ],

        'simas-hebat' => [
            'label' => 'SIMAS Hebat (Data Pegawai)',
            'icon' => 'lucide-id-card',
            'test' => \Nawasara\Registry\Services\SimasHebatClient::class.'@testConnection',
            'fields' => [
                // Cukup domainnya; jalur /api/v1/external/pegawai/ dibentuk
                // paketnya sendiri.
                'base_url' => ['label' => 'Base URL', 'type' => 'text', 'placeholder' => 'https://simashebat.ponorogo.go.id'],
                'token' => ['label' => 'Bearer Token', 'type' => 'password'],
                'app_id' => ['label' => 'App ID', 'type' => 'password'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Access Log
    |--------------------------------------------------------------------------
    |
    | log_reads: Catat setiap kali credential dibaca oleh sistem.
    | retention_days: Hapus access log lebih dari N hari.
    |
    | ⚠️ Kedua setelan ini ADA sejak awal, tetapi sampai 21 September 2026
    | tidak ada yang menjalankan pembersihannya. Tabelnya tumbuh menjadi
    | 5,9 juta baris (~90 ribu per hari) dan `count()` atasnya butuh satu
    | detik penuh, yang terasa di setiap halaman panel yang menampilkan
    | jumlah. Sekarang ada `nawasara-vault:prune-access-log` yang dijadwalkan
    | tiap hari; lihat blok `prune` di bawah.
    |
    */

    /*
     * Mencatat pembacaan oleh SISTEM, bukan oleh manusia.
     *
     * Diukur 21 September 2026: dari 2,5 juta catatan dalam 30 hari,
     * 2.524.082 berasal dari `system` dan hanya 11.241 dari `user`. Yang
     * 99,6% itu adalah Nawasara membaca kredensialnya sendiri tiap kali sync
     * berjalan, bukan jejak audit yang pernah dibaca orang.
     *
     * Dibiarkan menyala karena jejak "siapa membaca rahasia apa" memang
     * bagian dari alasan Vault ada. Yang membuatnya sanggup ditanggung adalah
     * cache di VaultManager (lihat `cache_ttl`) plus pembersihan terjadwal,
     * bukan mematikan pencatatannya.
     *
     * Bila kelak tetap terlalu ramai, matikan ini dan catatan `user` akan
     * tetap tersimpan lewat jalur `create`/`update`/`delete`.
     */
    'log_reads' => env('VAULT_LOG_READS', true),

    /*
     * Berapa detik nilai kredensial boleh ditahan di cache.
     *
     * Sebelum ada ini, tiap `Vault::get()` menembak basis data tiga kali:
     * SELECT, UPDATE `last_accessed_at`, INSERT log. Sebuah klien memanggil
     * Vault sekali per FIELD, jadi menyambung ke satu basis data saja berarti
     * empat panggilan (host, port, username, password), dan itu berulang tiap
     * beberapa menit untuk tiap target. Terukur 53 baris log per menit.
     *
     * ⚠️ Jangan dibuat panjang. Kredensial yang baru dirotasi admin harus
     * segera berlaku; satu menit basi dapat diterima, satu jam tidak.
     * `set()` dan `delete()` membuang cache-nya sendiri, jadi rotasi lewat
     * panel berlaku seketika tanpa menunggu TTL.
     *
     * 0 mematikan cache sepenuhnya, kembali ke perilaku lama.
     */
    'cache_ttl' => (int) env('VAULT_CACHE_TTL', 60),

    'retention_days' => (int) env('VAULT_RETENTION_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | Pembersihan access log
    |--------------------------------------------------------------------------
    |
    | Menjalankan `nawasara-vault:prune-access-log` tiap hari, menghapus
    | catatan yang lebih tua dari `retention_days` secara bertahap.
    |
    | Jamnya mengikuti Asia/Jakarta, disetel di ServiceProvider, karena
    | `app.timezone` bernilai UTC dan jadwal jam dinding tanpa itu meleset
    | tujuh jam.
    |
    */
    'prune' => [
        'enabled' => env('VAULT_PRUNE_ENABLED', true),
        'cron' => env('VAULT_PRUNE_CRON', '10 3 * * *'),
    ],
];
