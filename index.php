<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poxzy Store - อีเมลชั่วคราว</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0a1929 0%, #1a237e 50%, #0d47a1 100%);
            min-height: 100vh;
            padding: 30px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(25, 118, 210, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(13, 71, 161, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(66, 165, 245, 0.2) 0%, transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            padding: 30px 0;
            animation: fadeInDown 1s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #64b5f6 0%, #42a5f5 50%, #2196f3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            text-shadow: 0 0 40px rgba(100, 181, 246, 0.5);
        }

        .header p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        .main-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-radius: 32px;
            box-shadow: 
                0 25px 80px rgba(0, 0, 0, 0.4),
                0 10px 30px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeInUp 1s ease-out 0.2s backwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .email-section {
            background: linear-gradient(180deg, rgba(227, 242, 253, 0.95) 0%, rgba(187, 222, 251, 0.9) 100%);
            padding: 50px;
            text-align: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .email-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(25, 118, 210, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .domain-selector {
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .domain-selector select {
            padding: 14px 24px;
            border-radius: 16px;
            border: 2px solid rgba(25, 118, 210, 0.2);
            background: white;
            font-size: 1rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0d47a1;
            cursor: pointer;
            min-width: 280px;
            box-shadow: 0 8px 24px rgba(25, 118, 210, 0.15);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }

        .domain-selector select:hover {
            border-color: #1976d2;
            box-shadow: 0 12px 32px rgba(25, 118, 210, 0.25);
            transform: translateY(-2px);
        }

        .domain-selector select:focus {
            outline: none;
            border-color: #1976d2;
            box-shadow: 0 0 0 4px rgba(25, 118, 210, 0.15);
        }

        .email-display {
            background: white;
            border-radius: 20px;
            padding: 28px 40px;
            margin: 25px 0;
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            border: 2px solid rgba(25, 118, 210, 0.1);
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .email-display:hover {
            box-shadow: 
                0 12px 40px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            border-color: rgba(25, 118, 210, 0.2);
        }

        .email-address {
            font-size: 1.6rem;
            font-weight: 600;
            color: #0d47a1;
            word-break: break-all;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 14px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
        }

        .copy-btn {
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(25, 118, 210, 0.4);
        }

        .copy-btn:hover {
            box-shadow: 0 10px 30px rgba(25, 118, 210, 0.6);
        }

        .refresh-btn {
            background: linear-gradient(135deg, #42a5f5 0%, #2196f3 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(66, 165, 245, 0.4);
        }

        .refresh-btn:hover {
            box-shadow: 0 10px 30px rgba(66, 165, 245, 0.6);
        }

        .new-email-btn {
            background: linear-gradient(135deg, #212121 0%, #000000 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        .new-email-btn:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        }

        .expires-info {
            color: #546e7a;
            font-size: 0.95rem;
            margin-top: 20px;
            font-weight: 400;
            position: relative;
            z-index: 2;
        }

        .expires-info strong {
            color: #0d47a1;
            font-weight: 600;
        }

        .emails-section {
            padding: 45px;
        }

        .section-title {
            font-size: 1.6rem;
            font-weight: 600;
            color: #0d47a1;
            margin-bottom: 30px;
            padding-bottom: 18px;
            border-bottom: 3px solid rgba(25, 118, 210, 0.15);
            letter-spacing: -0.3px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #1976d2, #42a5f5);
            border-radius: 2px;
        }

        .email-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .email-item {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 18px;
            padding: 24px 28px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid rgba(25, 118, 210, 0.1);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .email-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #1976d2, #42a5f5);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .email-item:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateX(8px);
            border-color: rgba(25, 118, 210, 0.3);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12);
        }

        .email-item:hover::before {
            opacity: 1;
        }

        .email-item.unread {
            background: linear-gradient(135deg, rgba(25, 118, 210, 0.08) 0%, rgba(13, 71, 161, 0.08) 100%);
            border-color: rgba(25, 118, 210, 0.25);
        }

        .email-item.unread::before {
            opacity: 1;
        }

        .email-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .email-sender {
            font-weight: 600;
            color: #0d47a1;
            font-size: 1.1rem;
        }

        .email-time {
            color: #90a4ae;
            font-size: 0.9rem;
            font-weight: 400;
        }

        .email-subject {
            font-weight: 500;
            color: #37474f;
            margin-bottom: 10px;
            font-size: 1.05rem;
        }

        .email-preview {
            color: #546e7a;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 400;
        }

        .no-emails {
            text-align: center;
            padding: 80px 30px;
            color: #90a4ae;
        }

        .no-emails-icon {
            font-size: 4.5rem;
            margin-bottom: 24px;
            opacity: 0.5;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .no-emails p {
            font-size: 1.15rem;
            font-weight: 400;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(12px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 30px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(30px);
            border-radius: 28px;
            max-width: 750px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 
                0 30px 80px rgba(0, 0, 0, 0.4),
                0 15px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: modalSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-header {
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            color: white;
            padding: 28px 32px;
            border-radius: 28px 28px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 24px rgba(25, 118, 210, 0.4);
            position: relative;
            overflow: hidden;
        }

        .modal-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 15s linear infinite;
        }

        .modal-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            position: relative;
            z-index: 1;
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg) scale(1.1);
        }

        .modal-body {
            padding: 32px;
        }

        .modal-email-info {
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 2px solid rgba(0, 0, 0, 0.08);
        }

        .modal-email-info div {
            margin-bottom: 12px;
        }

        .modal-email-info label {
            font-weight: 600;
            color: #546e7a;
            margin-right: 12px;
            font-size: 0.95rem;
        }

        .modal-email-info span {
            color: #0d47a1;
            font-size: 1rem;
            font-weight: 500;
        }

        .modal-email-body {
            background: rgba(227, 242, 253, 0.6);
            padding: 26px;
            border-radius: 16px;
            white-space: pre-wrap;
            line-height: 1.8;
            color: #37474f;
            font-size: 1rem;
            border: 2px solid rgba(25, 118, 210, 0.1);
            font-weight: 400;
        }

        .delete-btn {
            background: linear-gradient(135deg, #212121 0%, #000000 100%);
            color: white;
            border: none;
            padding: 12px 26px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 24px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .loading {
            text-align: center;
            padding: 50px;
            color: #90a4ae;
        }

        .loading-spinner {
            border: 4px solid rgba(0, 0, 0, 0.08);
            border-top: 4px solid #1976d2;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            animation: spin 1s linear infinite;
            margin: 0 auto 24px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .toast {
            position: fixed;
            bottom: 35px;
            right: 35px;
            background: rgba(13, 71, 161, 0.95);
            backdrop-filter: blur(20px);
            color: white;
            padding: 16px 30px;
            border-radius: 16px;
            box-shadow: 
                0 12px 32px rgba(0, 0, 0, 0.3),
                0 6px 16px rgba(0, 0, 0, 0.2);
            transform: translateY(120px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1001;
            font-size: 1rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 10px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.1); }
        }

        .status-online {
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            box-shadow: 0 0 20px rgba(25, 118, 210, 0.6);
        }

        .status-offline {
            background: linear-gradient(135deg, #212121 0%, #000000 100%);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.6);
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.2rem;
            }

            .email-display {
                flex-direction: column;
            }

            .email-address {
                font-size: 1.3rem;
            }

            .btn {
                width: 100%;
                margin: 6px 0;
            }

            .domain-selector select {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>POXZY STORE</h1>
            <p>อีเมลชั่วคราว  ระบบ GEN Email ชั่วคราวไม่ระบุนาม</p>
        </div>

        <div class="main-card">
            <div class="email-section">
                <div class="domain-selector">
                    <select id="domainSelect">
                        <option value="">กำลังโหลดโดเมน...</option>
                    </select>
                </div>
                <div class="email-display">
                    <span class="email-address" id="emailAddress">กำลังโหลด...</span>
                    <button class="btn copy-btn" onclick="copyEmail()">คัดลอก</button>
                    <button class="btn refresh-btn" onclick="refreshEmails()">รีเฟรช</button>
                    <button class="btn new-email-btn" onclick="generateNewEmail()">อีเมลใหม่</button>
                </div>
                <div class="expires-info">
                    <span class="status-indicator status-online" id="statusIndicator"></span>
                    <span id="statusText">เชื่อมต่อแล้ว</span> | หมดอายุใน: <strong id="expiresAt">--</strong>
                </div>
            </div>

            <div class="emails-section">
                <h2 class="section-title">กล่องข้อความ</h2>
                <div class="email-list" id="emailList">
                    <div class="no-emails">
                        <div class="no-emails-icon">📭</div>
                        <p>ยังไม่มีข้อความ</p>
                        <p style="font-size: 0.95rem; margin-top: 12px; font-weight: 400;">ข้อความจะปรากฏที่นี่เมื่อมีการส่งมา</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="emailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalSubject">หัวข้อ</h2>
                <button class="close-btn" onclick="closeModal()">×</button>
            </div>
            <div class="modal-body">
                <div class="modal-email-info">
                    <div>
                        <label>ผู้ส่ง:</label>
                        <span id="modalSender">--</span>
                    </div>
                    <div>
                        <label>เวลา:</label>
                        <span id="modalTime">--</span>
                    </div>
                </div>
                <div class="modal-email-body" id="modalBody">
                    --
                </div>
                <button class="delete-btn" onclick="deleteEmail()">🗑️ ลบข้อความ</button>
            </div>
        </div>
    </div>

    <div class="toast" id="toast">คัดลอกเรียบร้อย!</div>

    <script>
        let currentEmail = '';
        let currentToken = '';
        let currentEmailId = null;
        let refreshInterval = null;
        let previousEmailCount = 0;
        let availableDomains = [];
        const API_BASE = 'https://api.mail.tm';

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadDomains();
            const savedData = localStorage.getItem('tempmail_data');
            if (savedData) {
                try {
                    const data = JSON.parse(savedData);
                    currentEmail = data.email;
                    currentToken = data.token;
                    document.getElementById('emailAddress').textContent = currentEmail;
                    refreshEmails();
                    startAutoRefresh();
                } catch (e) {
                    generateNewEmail();
                }
            } else {
                generateNewEmail();
            }

            // Add domain change listener
            document.getElementById('domainSelect').addEventListener('change', function() {
                if (this.value && currentEmail) {
                    generateNewEmail();
                }
            });
        });

        async function loadDomains() {
            try {
                const domainsRes = await fetch(`${API_BASE}/domains`);
                const domainsData = await domainsRes.json();
                availableDomains = domainsData['hydra:member'] || [];
                
                const select = document.getElementById('domainSelect');
                select.innerHTML = '';
                
                availableDomains.forEach(domain => {
                    const option = document.createElement('option');
                    option.value = domain.domain;
                    option.textContent = domain.domain;
                    select.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading domains:', error);
            }
        }

        async function generateNewEmail() {
            try {
                updateStatus(true);
                
                // Get selected domain or first available
                const selectedDomain = document.getElementById('domainSelect').value;
                const domain = selectedDomain || (availableDomains.length > 0 ? availableDomains[0].domain : null);
                
                if (!domain) {
                    showToast('ไม่พบโดเมน กรุณารีเฟรชหน้า');
                    return;
                }

                // Generate random username
                const username = Math.random().toString(36).substring(2, 10);
                const email = `${username}@${domain}`;
                const password = Math.random().toString(36).substring(2, 15);

                // Create account
                const accountRes = await fetch(`${API_BASE}/accounts`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        address: email,
                        password: password
                    })
                });
                const accountData = await accountRes.json();

                // Get token
                const tokenRes = await fetch(`${API_BASE}/token`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        address: email,
                        password: password
                    })
                });
                const tokenData = await tokenRes.json();

                currentEmail = email;
                currentToken = tokenData.token;
                document.getElementById('emailAddress').textContent = currentEmail;
                document.getElementById('expiresAt').textContent = '1 ชั่วโมง';
                previousEmailCount = 0;
                
                localStorage.setItem('tempmail_data', JSON.stringify({
                    email: currentEmail,
                    token: currentToken
                }));
                
                refreshEmails();
                showToast('สร้างอีเมลใหม่เรียบร้อย');
            } catch (error) {
                console.error('Error:', error);
                updateStatus(false);
                showToast('เกิดข้อผิดพลาด กรุณาลองใหม่');
            }
        }

        async function refreshEmails() {
            if (!currentToken) return;

            try {
                updateStatus(true);
                const res = await fetch(`${API_BASE}/messages`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                const data = await res.json();
                const emails = data['hydra:member'] || [];
                
                // Check for new emails
                if (emails.length > previousEmailCount && previousEmailCount > 0) {
                    const newCount = emails.length - previousEmailCount;
                    showToast(`มีอีเมลใหม่ ${newCount} ฉบับ!`);
                    playNotificationSound();
                }
                
                previousEmailCount = emails.length;
                displayEmails(emails);
            } catch (error) {
                console.error('Error:', error);
                updateStatus(false);
            }
        }

        function playNotificationSound() {
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 800;
                oscillator.type = 'sine';
                gainNode.gain.value = 0.3;
                
                oscillator.start();
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
                oscillator.stop(audioContext.currentTime + 0.3);
            } catch (e) {
                console.log('Audio not supported');
            }
        }

        function displayEmails(emails) {
            const emailList = document.getElementById('emailList');
            
            if (emails.length === 0) {
                emailList.innerHTML = `
                    <div class="no-emails">
                        <div class="no-emails-icon">📭</div>
                        <p>ยังไม่มีข้อความ</p>
                        <p style="font-size: 0.95rem; margin-top: 12px; font-weight: 400;">ข้อความจะปรากฏที่นี่เมื่อมีการส่งมา</p>
                    </div>
                `;
                return;
            }

            emailList.innerHTML = emails.map(email => `
                <div class="email-item unread" onclick="openEmail('${email.id}')">
                    <div class="email-header">
                        <span class="email-sender">${escapeHtml(email.from.address)}</span>
                        <span class="email-time">${formatTime(email.createdAt)}</span>
                    </div>
                    <div class="email-subject">${escapeHtml(email.subject || '(ไม่มีหัวข้อ)')}</div>
                    <div class="email-preview">${escapeHtml(email.intro || '')}</div>
                </div>
            `).join('');
        }

        async function openEmail(id) {
            currentEmailId = id;
            
            try {
                const res = await fetch(`${API_BASE}/messages/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                const email = await res.json();

                document.getElementById('modalSubject').textContent = email.subject || '(ไม่มีหัวข้อ)';
                document.getElementById('modalSender').textContent = email.from.address;
                document.getElementById('modalTime').textContent = formatTime(email.createdAt);
                
                const bodyRes = await fetch(`${API_BASE}/messages/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                const bodyData = await bodyRes.json();
                
                document.getElementById('modalBody').textContent = bodyData.text || bodyData.html?.replace(/<[^>]*>/g, '') || '(ไม่มีเนื้อหา)';
                document.getElementById('emailModal').classList.add('active');
                
                const emailItems = document.querySelectorAll('.email-item');
                emailItems.forEach(item => item.classList.remove('unread'));
            } catch (error) {
                console.error('Error:', error);
                showToast('เกิดข้อผิดพลาดในการโหลดอีเมล');
            }
        }

        function closeModal() {
            document.getElementById('emailModal').classList.remove('active');
            currentEmailId = null;
        }

        async function deleteEmail() {
            if (!currentEmailId) return;

            try {
                await fetch(`${API_BASE}/messages/${currentEmailId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${currentToken}`
                    }
                });
                closeModal();
                refreshEmails();
                showToast('ลบข้อความเรียบร้อย');
            } catch (error) {
                console.error('Error:', error);
                showToast('เกิดข้อผิดพลาดในการลบ');
            }
        }

        function copyEmail() {
            navigator.clipboard.writeText(currentEmail).then(() => {
                showToast('คัดลอกอีเมลเรียบร้อย');
            });
        }

        function startAutoRefresh() {
            if (refreshInterval) clearInterval(refreshInterval);
            refreshInterval = setInterval(() => {
                refreshEmails();
            }, 1000);
        }

        function formatTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleString('th-TH', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function updateStatus(online) {
            const indicator = document.getElementById('statusIndicator');
            const text = document.getElementById('statusText');
            
            if (online) {
                indicator.className = 'status-indicator status-online';
                text.textContent = 'เชื่อมต่อแล้ว';
            } else {
                indicator.className = 'status-indicator status-offline';
                text.textContent = 'ไม่ได้เชื่อมต่อ';
            }
        }

        document.getElementById('emailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
