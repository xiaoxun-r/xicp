<?php
// travel.php - 时空旅行跳转页面
$data = json_decode(file_get_contents(ICP_DATA_FILE), true) ?? ['sites' => []];
$sites = $data['sites'] ?? [];

// 过滤出正常状态的网站
$normalSites = array_filter($sites, function($site) {
    return ($site['status'] ?? '') === '正常';
});

// 随机选择一个正常网站
$randomSite = null;
if (!empty($normalSites)) {
    $randomSite = $normalSites[array_rand($normalSites)];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="description" content="XICP备案中心 - 时空旅行">
<meta name="keywords" content="ICP备案,网站备案,时空旅行,随机跳转">
<meta name="author" content="XICP备案中心">
<meta name="robots" content="noindex, nofollow">
<title>XICP备案中心 - 时空旅行</title>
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
.main-container{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;padding:80px 20px 40px;text-align:center;}
.travel-container{width:100%;max-width:500px;margin-bottom:32px;}
.travel-title{font-size:32px;font-weight:700;color:#1a202c;margin-bottom:16px;text-shadow:0 2px 8px rgba(0,0,0,0.04);display:flex;align-items:center;justify-content:center;gap:12px;}
.travel-subtitle{color:#718096;font-size:16px;margin-bottom:32px;line-height:1.5;}
.travel-card{background:rgba(255,255,255,0.9);border-radius:16px;padding:32px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);text-align:center;}
.site-info{display:flex;align-items:center;justify-content:center;gap:16px;margin-bottom:24px;}
.site-icon{width:64px;height:64px;border-radius:12px;object-fit:cover;}
.site-details{text-align:left;}
.site-name{font-size:20px;font-weight:600;color:#1a202c;margin-bottom:4px;}
.site-domain{font-size:14px;color:#718096;}
.countdown{font-size:48px;font-weight:700;color:#4299e1;margin:24px 0;font-family:monospace;}
.countdown-text{color:#718096;font-size:14px;margin-bottom:24px;}
.travel-actions{display:flex;gap:12px;justify-content:center;}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;transition:all 0.3s ease;border:none;}
.btn-primary{background:#4299e1;color:#ffffff;}
.btn-primary:hover{background:#3182ce;transform:translateY(-2px);}
.btn-secondary{background:rgba(255,255,255,0.1);color:#1a202c;border:1px solid rgba(226,232,240,0.8);}
.btn-secondary:hover{background:rgba(255,255,255,0.2);transform:translateY(-2px);}
.empty-state{text-align:center;padding:40px;color:#718096;}
.empty-state i{font-size:64px;margin-bottom:16px;display:block;color:#cbd5e0;}
.empty-state h3{font-size:20px;font-weight:600;margin-bottom:8px;color:#4a5568;}
.fade-in{animation:fadeIn 0.4s ease-out;}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@media(max-width:768px){
.header{padding:0 16px;}
.logo{font-size:18px;}
.travel-title{font-size:28px;}
.sidebar{width:80%;right:-80%;padding:80px 20px 20px;}
.travel-card{padding:24px;}
.site-info{flex-direction:column;text-align:center;}
.site-details{text-align:center;}
.countdown{font-size:40px;}
.travel-actions{flex-direction:column;}
.btn{justify-content:center;}
.main-container{padding:80px 16px 40px;}
}
@media(max-width:480px){
.travel-title{font-size:24px;}
.countdown{font-size:36px;}
}
</style>
</head>
<body>
<header class="header">
<a href="http://xiaoxun.my/icp/" class="logo">
<div class="logo-icon">
<img src="http://xiaoxun.my/favicon.ico" alt="XICP备案中心图标" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
<div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; background:rgba(255,255,255,0.2); border-radius:10px;">
<i class="ri-shield-keyhole-line"></i>
</div>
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
<li>
<a href="?action=search">
<i class="ri-search-line"></i>
<span>备案查询</span>
</a>
</li>
<li>
<a href="?action=home">
<i class="ri-home-4-line"></i>
<span>查看主页</span>
</a>
</li>
<li>
<a href="?action=join">
<i class="ri-add-circle-line"></i>
<span>加入X备</span>
</a>
</li>
<li>
<a href="?action=about">
<i class="ri-information-line"></i>
<span>关于X备</span>
</a>
</li>
</ul>
<div class="sidebar-footer">
<div class="sidebar-footer-info">
<div class="sidebar-footer-timer" id="timerDisplay">XICP备案中心已陪伴您0天0时0分0秒</div>
<div class="sidebar-footer-copyright">&copy; 2025 XICP备案中心 版权所有</div>
</div>
</div>
</nav>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<main class="main-container">
<div class="travel-container fade-in">
<h1 class="travel-title"><i class="ri-time-line"></i>时空旅行</h1>
<p class="travel-subtitle">随机探索已备案的正常网站，发现精彩内容</p>

<?php if ($randomSite): ?>
<div class="travel-card">
<div class="site-info">
<?php if (!empty($randomSite['site_icon'])): ?>
<img src="<?php echo $randomSite['site_icon']; ?>" alt="网站图标" class="site-icon" onerror="this.src='http://xiaoxun.my/favicon.ico'">
<?php endif; ?>
<div class="site-details">
<div class="site-name"><?php echo htmlspecialchars($randomSite['site_name']); ?></div>
<div class="site-domain"><?php echo $randomSite['domain']; ?></div>
</div>
</div>
<div class="countdown" id="countdown">5</div>
<div class="countdown-text">秒后即将跳转到目标网站...</div>
<div class="travel-actions">
<button class="btn btn-primary" onclick="redirectNow()">
<i class="ri-rocket-line"></i>立即前往
</button>
<button class="btn btn-secondary" onclick="cancelRedirect()">
<i class="ri-close-line"></i>取消跳转
</button>
</div>
</div>
<?php else: ?>
<div class="travel-card">
<div class="empty-state">
<i class="ri-map-pin-line"></i>
<h3>暂无可用网站</h3>
<p>当前没有正常状态的备案网站可供跳转</p>
<div style="margin-top: 24px;">
<a href="?action=home" class="btn btn-primary">
<i class="ri-home-4-line"></i>返回主页
</a>
</div>
</div>
</div>
<?php endif; ?>
</div>
</main>

<script>
<?php if ($randomSite): ?>
let countdown = 5;
let redirectUrl = 'http://<?php echo $randomSite['domain']; ?>';
let countdownInterval;

function startCountdown() {
    countdownInterval = setInterval(() => {
        countdown--;
        document.getElementById('countdown').textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(countdownInterval);
            window.location.href = redirectUrl;
        }
    }, 1000);
}

function redirectNow() {
    clearInterval(countdownInterval);
    window.location.href = redirectUrl;
}

function cancelRedirect() {
    clearInterval(countdownInterval);
    document.getElementById('countdown').textContent = '已取消';
    document.querySelector('.countdown-text').textContent = '跳转已取消，您可以手动选择其他操作';
    
    // 隐藏操作按钮
    const actions = document.querySelector('.travel-actions');
    if (actions) {
        actions.innerHTML = `
            <a href="?action=travel" class="btn btn-primary">
                <i class="ri-refresh-line"></i>重新旅行
            </a>
            <a href="?action=home" class="btn btn-secondary">
                <i class="ri-home-4-line"></i>返回主页
            </a>
        `;
    }
}

// 页面加载后开始倒计时
document.addEventListener('DOMContentLoaded', function() {
    startCountdown();
});
<?php endif; ?>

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

document.addEventListener('DOMContentLoaded',function(){
    setInterval(updateTimer,1000);
    updateTimer();
});
</script>
</body>
</html>