<?php
// home.php - 主页展示最新和随机网站
$data = json_decode(file_get_contents(ICP_DATA_FILE), true) ?? ['sites' => []];
$sites = $data['sites'] ?? [];

// 过滤掉审核中和未通过的网站
$validSites = array_filter($sites, function($site) {
    return ($site['status'] ?? '') !== '审核中' && ($site['status'] ?? '') !== '未通过';
});

// 按更新时间降序排列获取最新3条
$latestSites = array_slice($validSites, -3, 3);
$latestSites = array_reverse($latestSites);

// 随机获取20条，如果总数不足20条则取全部
$randomSites = $validSites;
shuffle($randomSites);
if (count($randomSites) > 20) {
    $randomSites = array_slice($randomSites, 0, 20);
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
<title>XICP备案中心 - 展示主页</title>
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
.main-container{display:flex;flex-direction:column;min-height:100vh;padding:80px 20px 40px;}
.home-header{text-align:center;margin-bottom:40px;}
.home-title{font-size:32px;font-weight:700;color:#1a202c;margin-bottom:12px;text-shadow:0 2px 8px rgba(0,0,0,0.04);}
.home-subtitle{color:#718096;font-size:16px;line-height:1.5;}
.section{margin-bottom:40px;}
.section-title{font-size:24px;font-weight:600;color:#1a202c;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.section-title i{color:#4299e1;}
.sites-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:20px;}
.site-card{background:rgba(255,255,255,0.9);border-radius:16px;padding:20px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid rgba(226,232,240,0.8);transition:all 0.3s ease;cursor:pointer;display:flex;align-items:flex-start;gap:16px;}
.site-card:hover{transform:translateY(-4px);box-shadow:0 8px 30px rgba(0,0,0,0.12);}
.site-icon{width:48px;height:48px;border-radius:12px;object-fit:cover;flex-shrink:0;}
.site-info{flex:1;display:flex;flex-direction:column;gap:4px;}
.site-name{font-size:16px;font-weight:600;color:#1a202c;line-height:1.4;}
.site-icp{font-size:13px;color:#718096;}
.empty-state{text-align:center;padding:40px;color:#718096;}
.empty-state i{font-size:48px;margin-bottom:16px;display:block;color:#cbd5e0;}
.fade-in{animation:fadeIn 0.4s ease-out;}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
.skeleton{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:loading 1.5s infinite;border-radius:8px;}
@keyframes loading{0%{background-position:200% 0;}100%{background-position:-200% 0;}}
.skeleton-icon{width:48px;height:48px;border-radius:12px;flex-shrink:0;}
.skeleton-text{height:16px;border-radius:4px;}
.skeleton-text.short{width:60%;}
@media(max-width:768px){
.header{padding:0 16px;}
.logo{font-size:18px;}
.home-title{font-size:28px;}
.sidebar{width:80%;right:-80%;padding:80px 20px 20px;}
.sites-grid{grid-template-columns:1fr;}
.main-container{padding:80px 16px 40px;}
.site-card{padding:16px;}
.site-icon{width:42px;height:42px;}
.skeleton-icon{width:42px;height:42px;}
}
@media(max-width:480px){
.home-title{font-size:24px;}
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
<a href="?action=join">
<i class="ri-add-circle-line"></i>
<span>加入X备</span>
</a>
</li>
<li>
<a href="?action=travel">
<i class="ri-time-line"></i>
<span>时空旅行</span>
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
<div class="home-header fade-in">
<h1 class="home-title">XICP备案中心</h1>
<p class="home-subtitle">展示已备案网站信息</p>
</div>

<div class="section fade-in">
<h2 class="section-title"><i class="ri-fire-line"></i>最新备案网站</h2>
<div class="sites-grid" id="latest-sites">
<?php if (!empty($latestSites)): ?>
<?php foreach ($latestSites as $site): ?>
<div class="site-card" onclick="window.location.href='?action=search&keyword=<?php echo $site['icp_number']; ?>'">
<img src="<?php echo $site['site_icon']; ?>" alt="网站图标" class="site-icon skeleton" onerror="this.src='http://xiaoxun.my/favicon.ico'" data-loaded="false">
<div class="site-info">
<div class="site-name"><?php echo htmlspecialchars($site['site_name']); ?></div>
<div class="site-icp">XICP备<?php echo $site['icp_number']; ?>号</div>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
<div class="empty-state">
<i class="ri-inbox-line"></i>
<p>暂无备案网站</p>
</div>
<?php endif; ?>
</div>
</div>

<div class="section fade-in">
<h2 class="section-title"><i class="ri-thumb-up-line"></i>系统推荐网站</h2>
<div class="sites-grid" id="random-sites">
<?php if (!empty($randomSites)): ?>
<?php foreach ($randomSites as $site): ?>
<div class="site-card" onclick="window.location.href='?action=search&keyword=<?php echo $site['icp_number']; ?>'">
<img src="<?php echo $site['site_icon']; ?>" alt="网站图标" class="site-icon skeleton" onerror="this.src='http://xiaoxun.my/favicon.ico'" data-loaded="false">
<div class="site-info">
<div class="site-name"><?php echo htmlspecialchars($site['site_name']); ?></div>
<div class="site-icp">XICP备<?php echo $site['icp_number']; ?>号</div>
</div>
</div>
<?php endforeach; ?>
<?php else: ?>
<div class="empty-state">
<i class="ri-inbox-line"></i>
<p>暂无备案网站</p>
</div>
<?php endif; ?>
</div>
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

// 骨架屏加载效果
document.addEventListener('DOMContentLoaded', function() {
    const siteIcons = document.querySelectorAll('.site-icon');
    
    siteIcons.forEach(icon => {
        const img = new Image();
        img.src = icon.src;
        
        img.onload = function() {
            // 图片加载完成后移除骨架屏效果
            setTimeout(() => {
                icon.classList.remove('skeleton');
                icon.setAttribute('data-loaded', 'true');
            }, 1000); // 1秒后移除骨架屏
        };
        
        img.onerror = function() {
            // 如果图片加载失败，使用默认图标并移除骨架屏效果
            setTimeout(() => {
                icon.src = 'http://xiaoxun.my/favicon.ico';
                icon.classList.remove('skeleton');
                icon.setAttribute('data-loaded', 'true');
            }, 1000);
        };
        
        // 如果图片已经在缓存中，直接移除骨架屏
        if (img.complete) {
            setTimeout(() => {
                icon.classList.remove('skeleton');
                icon.setAttribute('data-loaded', 'true');
            }, 1000);
        }
    });
    
    setInterval(updateTimer,1000);
    updateTimer();
});
</script>
</body>
</html>