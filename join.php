<?php
session_start();
error_reporting(0);
ini_set('display_errors','0');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' https://cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' https://cdn.jsdelivr.net; img-src \'self\' data: https: http:; font-src \'self\' https://cdn.jsdelivr.net; connect-src \'self\';');
header('Content-Type: text/html; charset=utf-8');
define('APP_ROOT',__DIR__);
define('DATA_DIR',APP_ROOT.'/data');
define('ICP_DATA_FILE',DATA_DIR.'/icp_data.json');

// 处理表单提交
$message = '';
$messageType = ''; // success, error
$selectedNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 验证验证码
    if (empty($_POST['captcha']) || empty($_SESSION['captcha']) || 
        empty($_SESSION['captcha_time']) || 
        (time() - $_SESSION['captcha_time'] > 300) || // 5分钟超时
        strtolower($_POST['captcha']) !== strtolower($_SESSION['captcha'])) {
        $message = '验证码错误或已过期';
        $messageType = 'error';
    } else {
        // 验证通过，处理数据
        $selectedNumber = $_POST['icp_number'] ?? '';
        $domain = htmlspecialchars(trim($_POST['domain'] ?? ''), ENT_QUOTES, 'UTF-8');
        $siteName = htmlspecialchars(trim($_POST['site_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $owner = htmlspecialchars(trim($_POST['owner'] ?? ''), ENT_QUOTES, 'UTF-8');
        $siteInfo = htmlspecialchars(trim($_POST['site_info'] ?? ''), ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars(trim($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
        $qqNumber = htmlspecialchars(trim($_POST['qq_number'] ?? ''), ENT_QUOTES, 'UTF-8');
        $siteIcon = htmlspecialchars(trim($_POST['site_icon'] ?? ''), ENT_QUOTES, 'UTF-8');
        
        // 严格验证数据
        if (empty($selectedNumber) || empty($domain) || empty($siteName) || empty($owner) || empty($siteInfo) || empty($email) || empty($siteIcon)) {
            $message = '请填写所有必填字段';
            $messageType = 'error';
        } elseif (!preg_match('/^2025\d{4}$/', $selectedNumber)) {
            $message = '备案号格式不正确';
            $messageType = 'error';
        } elseif (strlen($domain) > 20 || strlen($siteName) > 20 || strlen($owner) > 20 || 
                  strlen($siteInfo) > 50 || strlen($email) > 20 || strlen($qqNumber) > 20 || strlen($siteIcon) > 200) {
            $message = '某些字段长度超过限制';
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = '邮箱格式不正确';
            $messageType = 'error';
        } elseif (!empty($qqNumber) && !preg_match('/^\d{5,20}$/', $qqNumber)) {
            $message = 'QQ号必须为5-20位纯数字';
            $messageType = 'error';
        } elseif (!filter_var($siteIcon, FILTER_VALIDATE_URL)) {
            $message = '网站图标链接格式不正确';
            $messageType = 'error';
        } else {
            // 检查备案号是否已被占用
            $data = json_decode(file_get_contents(ICP_DATA_FILE), true) ?? ['sites'=>[]];
            $numberExists = false;
            foreach ($data['sites'] as $site) {
                if (isset($site['icp_number']) && $site['icp_number'] === $selectedNumber) {
                    $numberExists = true;
                    break;
                }
            }
            
            if ($numberExists) {
                $message = '该备案号已被占用，请选择其他号码';
                $messageType = 'error';
            } else {
                // 添加新备案信息
                $newSite = [
                    'id' => count($data['sites']) + 1,
                    'domain' => $domain,
                    'qq_number' => $qqNumber,
                    'email' => $email,
                    'icp_number' => $selectedNumber,
                    'site_name' => $siteName,
                    'site_info' => $siteInfo,
                    'site_icon' => $siteIcon,
                    'owner' => $owner,
                    'update_time' => date('Y-m-d H:i:s'),
                    'status' => '审核中'
                ];
                
                $data['sites'][] = $newSite;
                $data['last_updated'] = date('Y-m-d H:i:s');
                
                if (file_put_contents(ICP_DATA_FILE, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT))) {
                    // 清除验证码会话
                    unset($_SESSION['captcha']);
                    unset($_SESSION['captcha_time']);
                    
                    // 显示成功消息
                    $message = "备案申请提交成功！请在您的网站页脚添加以下代码：<br><code>&lt;a href=\"http://xiaoxun.my/icp/?keyword={$selectedNumber}\" target=\"_blank\"&gt;XICP备{$selectedNumber}号&lt;/a&gt;</code><br>我们会在7个工作日内进行审核。";
                    $messageType = 'success';
                } else {
                    $message = '提交失败，请稍后重试';
                    $messageType = 'error';
                }
            }
        }
    }
}

// 获取已占用的备案号
$data = json_decode(file_get_contents(ICP_DATA_FILE), true) ?? ['sites'=>[]];
$occupiedNumbers = [];
foreach ($data['sites'] as $site) {
    if (isset($site['icp_number']) && $site['status'] !== '已通过') {
        $occupiedNumbers[] = $site['icp_number'];
    }
}

// 按号码开头分类
$numberGroups = [
    '0开头' => [],
    '1开头' => [],
    '2开头' => [],
    '3开头' => [],
    '4开头' => [],
    '5开头' => [],
    '6开头' => [],
    '7开头' => [],
    '8开头' => [],
    '9开头' => []
];

for($i = 0; $i <= 9999; $i++) {
    $number = sprintf('%04d', $i);
    $firstDigit = substr($number, 0, 1);
    $groupKey = $firstDigit . '开头';
    $numberGroups[$groupKey][] = $number;
}

function generateJoinSidebarMenu() {
    return [
        ['action'=>'home','icon'=>'ri-home-4-line','text'=>'查看主页'],
        ['action'=>'search','icon'=>'ri-search-line','text'=>'备案查询'],
        ['action'=>'travel','icon'=>'ri-time-line','text'=>'时空旅行'],
        ['action'=>'about','icon'=>'ri-information-line','text'=>'关于X备']
    ];
}
?>



<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="description" content="XICP备案中心 - 个人网站备案信息查询平台">
<meta name="keywords" content="ICP备案,网站备案,域名查询,XICP备案,个人备案,备案查询">
<meta name="author" content="XICP备案中心">
<meta name="robots" content="index, follow">
<title>XICP备案中心 - 加入X备</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;background:linear-gradient(135deg,#f8fafc 0%,#e2e8f0 100%);min-height:100vh;color:#1a202c;position:relative;overflow-x:hidden;line-height:1.6;}
.glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.2);border-radius:16px;}
.glass-dark{background:rgba(255,255,255,0.1);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border:1px solid rgba(255,255,255,0.15);border-radius:12px;}
.header{position:fixed;top:0;left:0;right:0;height:64px;background:rgba(255,255,255,0.1);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border-bottom:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:space-between;padding:0 24px;z-index:1000;box-shadow:0 1px 20px rgba(0,0,0,0.04);}
.logo{display:flex;align-items:center;gap:12px;font-size:20px;font-weight:700;color:#1a202c;text-decoration:none;}
.logo:hover{color:#4299e1;}
.logo-icon{width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#4299e1;overflow:hidden;}
.logo-icon img{width:100%;height:100%;object-fit:cover;}
.header-right{display:flex;align-items:center;gap:16px;}
.hamburger{display:flex;flex-direction:column;gap:3px;cursor:pointer;padding:8px;border-radius:10px;transition:all 0.2s ease;position:relative;z-index:1002;}
.hamburger:hover{background:rgba(255,255,255,0.1);}
.hamburger span{width:20px;height:2px;background:#1a202c;border-radius:1px;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);}
.sidebar{position:fixed;top:0;right:-25vw;width:25vw;height:100vh;background:rgba(255,255,255,0.95);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border-left:1px solid rgba(255,255,255,0.2);z-index:2000;padding:80px 24px 20px;transition:right 0.4s cubic-bezier(0.4,0,0.2,1);box-shadow:-8px 0 32px rgba(0,0,0,0.1);overflow-y:auto;display:flex;flex-direction:column;}
.sidebar.open{right:0;}
.sidebar-header{position:absolute;top:0;left:0;right:0;height:64px;display:flex;align-items:center;padding:0 20px;}
.sidebar-header-info{display:flex;align-items:center;gap:12px;font-size:16px;font-weight:600;color:#1a202c;}
.sidebar-header-icon{width:24px;height:24px;border-radius:6px;overflow:hidden;}
.sidebar-header-icon img{width:100%;height:100%;object-fit:cover;}
.sidebar-close{position:absolute;top:16px;right:16px;width:32px;height:32px;border:none;background:rgba(255,255,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;color:#1a202c;transition:all 0.2s ease;}
.sidebar-close:hover{background:rgba(255,255,255,0.2);}
.sidebar-menu{list-style:none;flex:1;}
.sidebar-menu li{margin-bottom:4px;}
.sidebar-menu a{display:flex;align-items:center;gap:12px;color:#1a202c;text-decoration:none;padding:16px 20px;border-radius:12px;transition:all 0.2s ease;font-size:16px;font-weight:500;}
.sidebar-menu a:hover{background:rgba(255,255,255,0.1);transform:translateX(8px);color:#4299e1;}
.sidebar-menu i{font-size:18px;width:20px;text-align:center;}
.sidebar-footer{border-top:1px solid rgba(226,232,240,0.8);padding-top:20px;margin-top:auto;text-align:center;}
.sidebar-footer-info{font-size:14px;color:#718096;line-height:1.5;}
.sidebar-footer-timer{font-size:13px;color:#718096;margin-bottom:8px;}
.sidebar-footer-copyright{font-size:12px;color:#718096;}
.overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.3);z-index:1500;opacity:0;visibility:hidden;transition:all 0.3s ease;backdrop-filter:blur(2px);}
.overlay.show{opacity:1;visibility:visible;}
.main-container{display:flex;flex-direction:column;align-items:center;justify-content:flex-start;min-height:100vh;padding:80px 20px 40px;text-align:center;}
.join-container{width:100%;max-width:800px;margin-bottom:32px;}
.join-title{font-size:32px;font-weight:700;color:#1a202c;margin-bottom:12px;text-shadow:0 2px 8px rgba(0,0,0,0.04);}
.join-subtitle{color:#718096;font-size:16px;margin-bottom:40px;line-height:1.5;}
.number-selection{background:rgba(255,255,255,0.9);border-radius:16px;padding:24px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);margin-bottom:24px;}
.number-selection-title{font-size:20px;font-weight:600;margin-bottom:20px;color:#1a202c;text-align:left;}
.number-group{margin-bottom:24px;}
.number-group-title{font-size:16px;font-weight:600;color:#4a5568;margin-bottom:12px;text-align:left;padding-bottom:8px;border-bottom:1px solid rgba(226,232,240,0.8);}
.number-grid{display:grid;grid-template-columns:repeat(10,1fr);gap:6px;margin-bottom:12px;}
.number-item{height:40px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.8);border:1px solid rgba(226,232,240,0.8);border-radius:8px;font-size:13px;font-weight:600;color:#1a202c;cursor:pointer;transition:all 0.2s ease;}
.number-item:hover{background:rgba(66,153,225,0.1);border-color:#4299e1;transform:translateY(-1px);}
.number-item.selected{background:#4299e1;color:#ffffff;border-color:#4299e1;}
.number-item.occupied{background:rgba(160,174,192,0.2);color:#a0aec0;cursor:not-allowed;}
.number-item.occupied:hover{background:rgba(160,174,192,0.2);border-color:rgba(226,232,240,0.8);transform:none;}
.number-prefix{font-size:14px;color:#718096;margin-bottom:8px;text-align:left;}
.info-form{background:rgba(255,255,255,0.9);border-radius:16px;padding:32px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);margin-bottom:24px;}
.info-form-title{font-size:20px;font-weight:600;margin-bottom:20px;color:#1a202c;text-align:left;}
.form-group{margin-bottom:20px;text-align:left;}
.form-label{display:block;margin-bottom:8px;font-weight:600;color:#1a202c;}
.form-input{width:100%;height:48px;background:rgba(255,255,255,0.9);border:1px solid rgba(226,232,240,0.8);border-radius:12px;padding:0 16px;color:#1a202c;font-size:16px;outline:none;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);}
.form-input:focus{border-color:#4299e1;background:rgba(255,255,255,1);box-shadow:0 0 0 3px rgba(66,153,225,0.1);}
.form-textarea{width:100%;min-height:100px;background:rgba(255,255,255,0.9);border:1px solid rgba(226,232,240,0.8);border-radius:12px;padding:16px;color:#1a202c;font-size:16px;outline:none;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);resize:vertical;}
.form-textarea:focus{border-color:#4299e1;background:rgba(255,255,255,1);box-shadow:0 0 0 3px rgba(66,153,225,0.1);}
.captcha-container{display:flex;gap:12px;align-items:stretch;}
.captcha-input{flex:1;height:48px;}
.captcha-image{flex:0 0 120px;height:48px;border-radius:12px;border:1px solid rgba(226,232,240,0.8);cursor:pointer;object-fit:cover;}
.submit-btn{width:100%;height:48px;background:#4299e1;border:none;border-radius:12px;color:#ffffff;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;margin-top:8px;}
.submit-btn:hover{background:#3182ce;transform:translateY(-2px);}
.submit-btn:disabled{background:#a0aec0;cursor:not-allowed;transform:none;}
.message{background:rgba(255,255,255,0.9);border-radius:16px;padding:24px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);margin-bottom:24px;text-align:left;}
.message.success{border-left:4px solid #38a169;background:rgba(72,187,120,0.05);}
.message.error{border-left:4px solid #e53e3e;background:rgba(229,62,62,0.05);}
.message-title{font-weight:600;margin-bottom:8px;font-size:18px;}
.message.success .message-title{color:#38a169;}
.message.error .message-title{color:#e53e3e;}
.message-content{color:#4a5568;line-height:1.5;}
.code-block{background:rgba(0,0,0,0.05);padding:12px;border-radius:8px;margin:12px 0;font-family:monospace;font-size:14px;overflow-x:auto;}
.continue-btn{width:100%;height:48px;background:#38a169;border:none;border-radius:12px;color:#ffffff;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;margin-top:16px;}
.continue-btn:hover{background:#2f855a;transform:translateY(-2px);}
.notice-modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:3000;opacity:0;visibility:hidden;transition:all 0.3s ease;}
.notice-modal.show{opacity:1;visibility:visible;}
.notice-content{background:rgba(255,255,255,0.95);backdrop-filter:blur(20px);border-radius:16px;padding:32px;max-width:500px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.2);border:1px solid rgba(255,255,255,0.3);transform:translateY(20px);transition:transform 0.3s ease;}
.notice-modal.show .notice-content{transform:translateY(0);}
.notice-title{font-size:24px;font-weight:700;color:#1a202c;margin-bottom:20px;text-align:center;}
.notice-list{list-style:none;margin-bottom:24px;}
.notice-list li{display:flex;align-items:flex-start;gap:12px;margin-bottom:16px;color:#4a5568;line-height:1.5;}
.notice-list i{color:#4299e1;font-size:18px;margin-top:2px;flex-shrink:0;}
.notice-buttons{display:flex;gap:12px;}
.notice-btn{flex:1;height:48px;border:none;border-radius:12px;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;}
.notice-btn.confirm{background:#4299e1;color:#ffffff;}
.notice-btn.confirm:hover{background:#3182ce;transform:translateY(-2px);}
.notice-btn.cancel{background:rgba(160,174,192,0.2);color:#4a5568;}
.notice-btn.cancel:hover{background:rgba(160,174,192,0.3);transform:translateY(-2px);}
.page{display:none;animation:fadeInUp 0.5s ease-out;}
.page.active{display:block;}
@keyframes fadeInUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeOutDown{from{opacity:1;transform:translateY(0);}to{opacity:0;transform:translateY(30px);}}
@media(max-width:768px){
.header{padding:0 16px;}
.logo{font-size:18px;}
.join-title{font-size:28px;}
.join-subtitle{font-size:14px;}
.sidebar{width:80%;right:-80%;padding:80px 20px 20px;}
.number-grid{grid-template-columns:repeat(5,1fr);gap:6px;}
.number-item{height:35px;font-size:12px;}
.info-form{padding:24px;}
.captcha-container{flex-direction:row;}
.captcha-image{flex:0 0 100px;}
.main-container{padding:80px 16px 40px;}
.notice-content{padding:24px;}
.notice-title{font-size:20px;}
}
@media(max-width:480px){
.join-title{font-size:24px;}
.number-grid{grid-template-columns:repeat(5,1fr);gap:4px;}
.number-item{height:32px;font-size:11px;}
.captcha-container{gap:8px;}
.captcha-image{flex:0 0 90px;}
}
.fade-in{animation:fadeIn 0.4s ease-out;}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>
<header class="header">
<a href="http://xiaoxun.my/icp/" class="logo">
<div class="logo-icon">
<img src="http://xiaoxun.my/favicon.ico" alt="XICP备案中心图标" onerror="this.src='http://xiaoxun.my/favicon.ico'">
</div>
<span>XICP备案中心</span>
</a>
<div class="header-right">
<div class="hamburger" onclick="toggleSidebar()">
<span></span>
<span></span>
<span></span>
</div>
</div>
</header>
<nav class="sidebar" id="sidebar">
<div class="sidebar-header">
<div class="sidebar-header-info">
<div class="sidebar-header-icon">
<img src="http://xiaoxun.my/favicon.ico" alt="网站图标" onerror="this.src='http://xiaoxun.my/favicon.ico'">
</div>
<span>XICP备案中心</span>
</div>
<button class="sidebar-close" onclick="closeSidebar()"><i class="ri-close-line"></i></button>
</div>
<ul class="sidebar-menu">
<?php foreach(generateJoinSidebarMenu()as$item):?>
<li>
<a href="?action=<?php echo$item['action'];?>">
<i class="<?php echo$item['icon'];?>"></i>
<span><?php echo$item['text'];?></span>
</a>
</li>
<?php endforeach;?>
</ul>
<div class="sidebar-footer">
<div class="sidebar-footer-info">
<div class="sidebar-footer-timer" id="timerDisplay">XICP备案中心已陪伴您0天0时0分0秒</div>
<div class="sidebar-footer-copyright">&copy; 2025 XICP备案中心 版权所有</div>
</div>
</div>
</nav>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<div class="notice-modal" id="noticeModal">
<div class="notice-content">
<h2 class="notice-title">备案须知</h2>
<ul class="notice-list">
<li><i class="ri-alert-line"></i><span>禁止备案违法违规网站，包括但不限于涉及暴力、色情、赌博、诈骗等内容的网站</span></li>
<li><i class="ri-server-line"></i><span>网站需确保能长期稳定运行，避免备案后短期内关闭或无法访问</span></li>
</ul>
<div class="notice-buttons">
<button class="notice-btn cancel" onclick="cancelSelection()">取消选择</button>
<button class="notice-btn confirm" onclick="confirmSelection()">同意并继续</button>
</div>
</div>
</div>
<main class="main-container">
<div class="join-container fade-in">
<h1 class="join-title">加入X备</h1>
<p class="join-subtitle" id="subtitleText">选择您的备案号并填写相关信息</p>
<?php if($message):?>
<div class="message <?php echo $messageType; ?>">
<div class="message-title"><?php echo $messageType === 'success' ? '提交成功' : '提交失败'; ?></div>
<div class="message-content"><?php echo $message; ?><?php if($messageType === 'success'):?>
<button class="continue-btn" onclick="window.location.href='http://xiaoxun.my/icp/?keyword=<?php echo $selectedNumber; ?>'">查看我的备案信息</button>
<?php endif; ?></div>
</div>
<?php endif; ?>
<?php if($messageType !== 'success'):?>
<div class="page active" id="page1">
<div class="number-selection">
<div class="number-selection-title">选择备案号</div>
<div class="number-prefix">XICP备·2025</div>
<div id="numberGroupsContainer">
<?php foreach($numberGroups as $groupName => $numbers): ?>
<div class="number-group">
<div class="number-group-title"><?php echo $groupName; ?></div>
<div class="number-grid">
<?php foreach($numbers as $number): $fullNumber = '2025' . $number;$isOccupied = in_array($fullNumber, $occupiedNumbers);$class = $isOccupied ? 'number-item occupied' : 'number-item';echo "<div class='$class' data-number='$fullNumber'>$number</div>";endforeach; ?>
</div>
</div>
<?php endforeach; ?>
</div>
<div style="font-size:14px;color:#718096;text-align:left;"><i class="ri-information-line"></i> 灰色号码表示已被占用，请选择其他号码</div>
</div>
</div>
<div class="page" id="page2">
<form method="post" class="info-form" id="infoForm">
<div class="info-form-title">填写备案信息</div>
<input type="hidden" name="icp_number" id="icpNumber" value="">
<div class="form-group">
<label class="form-label" for="domain">网站域名 <span style="color:#e53e3e;">*</span></label>
<input type="text" id="domain" name="domain" class="form-input" placeholder="请输入网站纯域名（不含https://或http://）" maxlength="20" required>
</div>
<div class="form-group">
<label class="form-label" for="site_name">网站名称 <span style="color:#e53e3e;">*</span></label>
<input type="text" id="site_name" name="site_name" class="form-input" placeholder="请输入网站名称" maxlength="20" required>
</div>
<div class="form-group">
<label class="form-label" for="owner">所有者 <span style="color:#e53e3e;">*</span></label>
<input type="text" id="owner" name="owner" class="form-input" placeholder="请输入所有者名称" maxlength="20" required>
</div>
<div class="form-group">
<label class="form-label" for="site_info">网站信息 <span style="color:#e53e3e;">*</span></label>
<textarea id="site_info" name="site_info" class="form-textarea" placeholder="请输入网站信息" maxlength="50" required></textarea>
</div>
<div class="form-group">
<label class="form-label" for="site_icon">网站图标链接 <span style="color:#e53e3e;">*</span></label>
<input type="url" id="site_icon" name="site_icon" class="form-input" placeholder="请输入网站图标链接" maxlength="200" required>
</div>
<div class="form-group">
<label class="form-label" for="email">邮箱 <span style="color:#e53e3e;">*</span></label>
<input type="email" id="email" name="email" class="form-input" placeholder="请输入邮箱地址" maxlength="20" required>
</div>
<div class="form-group">
<label class="form-label" for="qq_number">QQ号（选填）</label>
<input type="text" id="qq_number" name="qq_number" class="form-input" placeholder="请输入QQ号" maxlength="20">
</div>
<div class="form-group">
<label class="form-label" for="captcha">验证码 <span style="color:#e53e3e;">*</span></label>
<div class="captcha-container">
<input type="text" id="captcha" name="captcha" class="form-input captcha-input" placeholder="输入验证码" required>
<img src="http://xiaoxun.my/icp/captcha.php" alt="验证码" class="captcha-image" onerror="this.src='http://xiaoxun.my/icp/captcha.php?'+Math.random()" onclick="this.src='http://xiaoxun.my/icp/captcha.php?'+Math.random()">
</div>
</div>
<div class="form-group" style="display:flex;gap:12px;">
<button type="button" class="submit-btn" style="background:#718096;flex:1;" onclick="switchPage(1)">返回选号</button>
<button type="submit" class="submit-btn" style="flex:2;">提交备案申请</button>
</div>
</form>
</div>
<?php endif; ?>
</div>
</main>
<script>
let selectedNumber='';
const startDate=new Date('2025-11-08T09:00:00');
function updateTimer(){
    const now=new Date();
    const diff=now-startDate;
    const days=Math.floor(diff/(1000*60*60*24));
    const hours=Math.floor((diff%(1000*60*60*24))/(1000*60*60));
    const minutes=Math.floor((diff%(1000*60*60))/(1000*60));
    const seconds=Math.floor((diff%(1000*60))/1000);
    const timerDisplay=document.getElementById('timerDisplay');
    if(timerDisplay){
        timerDisplay.textContent=`XICP备案中心已陪伴您${days}天${hours}时${minutes}分${seconds}秒`;
    }
}
function toggleSidebar(){
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
}
function closeSidebar(){
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('overlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
}
function switchPage(pageNumber){
    const currentPage=document.querySelector('.page.active');
    const nextPage=document.getElementById('page'+pageNumber);
    if(currentPage&&nextPage){
        currentPage.style.animation='fadeOutDown 0.4s ease-in';
        setTimeout(()=>{
            currentPage.classList.remove('active');
            nextPage.classList.add('active');
            nextPage.style.animation='fadeInUp 0.5s ease-out';
            window.scrollTo({top:0,behavior:'smooth'});
        },400);
    }
}
function showNoticeModal(){
    const modal=document.getElementById('noticeModal');
    modal.classList.add('show');
}
function hideNoticeModal(){
    const modal=document.getElementById('noticeModal');
    modal.classList.remove('show');
}
function cancelSelection(){
    hideNoticeModal();
    const previouslySelected=document.querySelector('.number-item.selected');
    if(previouslySelected){
        previouslySelected.classList.remove('selected');
    }
    selectedNumber='';
}
function confirmSelection(){
    hideNoticeModal();
    const icpNumberInput=document.getElementById('icpNumber');
    icpNumberInput.value=selectedNumber;
    const subtitleText=document.getElementById('subtitleText');
    subtitleText.textContent='您的选择：XICP备'+selectedNumber+'号';
    setTimeout(()=>{
        switchPage(2);
    },300);
}
document.addEventListener('DOMContentLoaded',function(){
    const numberGroupsContainer=document.getElementById('numberGroupsContainer');
    const subtitleText=document.getElementById('subtitleText');
    
    numberGroupsContainer.addEventListener('click',function(e){
        if(e.target.classList.contains('number-item')&&!e.target.classList.contains('occupied')){
            const previouslySelected=document.querySelector('.number-item.selected');
            if(previouslySelected){
                previouslySelected.classList.remove('selected');
            }
            e.target.classList.add('selected');
            selectedNumber=e.target.getAttribute('data-number');
            showNoticeModal();
        }
    });
    
    const captchaImage=document.querySelector('.captcha-image');
    if(captchaImage){
        captchaImage.addEventListener('click',function(){
            this.src='http://xiaoxun.my/icp/captcha.php?'+Math.random();
        });
    }
    
    document.addEventListener('error',function(e){
        if(e.target.tagName==='IMG'&&e.target.id!=='captchaImage'){
            e.target.src='http://xiaoxun.my/favicon.ico';
        }
    },true);
    
    setInterval(updateTimer,1000);
    updateTimer();
});
</script>
</body>
</html>