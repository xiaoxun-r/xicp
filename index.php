<?php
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
define('CONFIG_FILE',DATA_DIR.'/config.json');
if(!file_exists(DATA_DIR)){mkdir(DATA_DIR,0755,true);}
if(!file_exists(ICP_DATA_FILE)){
$initialData=['sites'=>[['id'=>1,'domain'=>'example.com','qq_number'=>'','email'=>'example@qq.com','icp_number'=>'20240000','site_name'=>'示例网站','site_info'=>'这是一个示例网站信息','site_icon'=>'http://xiaoxun.my/favicon.ico','owner'=>'xun','update_time'=>'2025-01-01','status'=>'正常']],'last_updated'=>date('Y-m-d H:i:s')];
file_put_contents(ICP_DATA_FILE,json_encode($initialData,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));}
if(!file_exists(CONFIG_FILE)){
$initialConfig=['version'=>'1.0.0','site_name'=>'XICP备案中心','site_description'=>'个人网站备案信息查询平台','last_update'=>date('Y-m-d H:i:s'),'statistics'=>['total_searches'=>0,'total_queries'=>0]];
file_put_contents(CONFIG_FILE,json_encode($initialConfig,JSON_UNESCAPED_UNICODE));}
$action=isset($_GET['action'])?htmlspecialchars(trim($_GET['action']),ENT_QUOTES,'UTF-8'):'search';
$keyword=isset($_GET['keyword'])?htmlspecialchars(trim($_GET['keyword']),ENT_QUOTES,'UTF-8'):'';
$searchResult=null;
$showResult=false;
$notFound=false;

// 根据action引入对应的PHP文件
switch($action){
    case 'home':
        include 'home.php';
        exit;
    case 'join':
        include 'join.php';
        exit;
    case 'travel':
        include 'travel.php';
        exit;
    case 'about':
        include 'about.php';
        exit;
    case 'doc':
        include 'doc.php';
        exit;
}

if($action==='search'&&!empty($keyword)){
$data=json_decode(file_get_contents(ICP_DATA_FILE),true)??['sites'=>[]];
foreach($data['sites']as$site){
if(isset($site['icp_number'])&&$site['icp_number']===$keyword){$searchResult=$site;break;}
if(isset($site['domain'])&&$site['domain']===$keyword){$searchResult=$site;break;}}
if($searchResult!==null){$showResult=true;}else{$notFound=true;}}
function generateSidebarMenu(){
return[['action'=>'home','icon'=>'ri-home-4-line','text'=>'查看主页'],['action'=>'join','icon'=>'ri-add-circle-line','text'=>'加入X备'],['action'=>'travel','icon'=>'ri-time-line','text'=>'时空旅行'],['action'=>'about','icon'=>'ri-information-line','text'=>'关于X备']];}
function getStatusClass($status){
switch($status){case'正常':return'status-normal';case'审核中':return'status-pending';case'未通过':return'status-rejected';default:return'status-unknown';}}
function getStatusIcon($status){
switch($status){case'正常':return'ri-checkbox-circle-line';case'审核中':return'ri-time-line';case'未通过':return'ri-close-circle-line';default:return'ri-question-line';}}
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
<title><?php if($showResult&&$searchResult){echo $searchResult['site_name'].' ｜ ';}?>XICP备案中心 - 备案查询</title>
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
.search-container{width:100%;max-width:600px;margin-bottom:32px;}
.search-title{font-size:32px;font-weight:700;color:#1a202c;margin-bottom:12px;text-shadow:0 2px 8px rgba(0,0,0,0.04);}
.search-subtitle{color:#718096;font-size:16px;margin-bottom:40px;line-height:1.5;}
.search-box{position:relative;width:100%;}
.search-input{width:100%;height:56px;background:rgba(255,255,255,0.9);border:1px solid rgba(226,232,240,0.8);border-radius:16px;padding:0 60px 0 24px;color:#1a202c;font-size:16px;outline:none;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);box-shadow:0 4px 20px rgba(0,0,0,0.06);}
.search-input:focus{border-color:#4299e1;background:rgba(255,255,255,1);box-shadow:0 6px 30px rgba(66,153,225,0.15);transform:translateY(-1px);}
.search-input::placeholder{color:#a0aec0;}
.search-btn{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:40px;height:40px;background:#4299e1;border:none;border-radius:12px;color:#ffffff;font-size:18px;cursor:pointer;transition:all 0.3s ease;display:flex;align-items:center;justify-content:center;}
.search-btn:hover{background:#3182ce;transform:translateY(-50%) scale(1.05);}
.result-container{width:100%;max-width:800px;margin-top:24px;animation:fadeIn 0.5s ease-out;}
.result-card{background:rgba(255,255,255,0.9);border-radius:16px;padding:32px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);text-align:left;}
.result-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid rgba(226,232,240,0.8);}
.domain-info{display:flex;align-items:flex-start;gap:16px;flex:1;}
.site-icon{width:64px;height:64px;border-radius:12px;object-fit:cover;border:1px solid rgba(226,232,240,0.8);}
.site-text-info{display:flex;flex-direction:column;gap:4px;}
.site-name{font-size:24px;font-weight:700;color:#1a202c;line-height:1.2;}
.site-domain{font-size:14px;color:#718096;}
.site-domain a{color:#4299e1;text-decoration:none;}
.site-domain a:hover{text-decoration:underline;}
.result-status{display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:8px;font-size:14px;font-weight:600;white-space:nowrap;}
.status-normal{background:rgba(72,187,120,0.1);color:#38a169;}
.status-pending{background:rgba(237,137,54,0.1);color:#dd6b20;}
.status-rejected{background:rgba(229,62,62,0.1);color:#e53e3e;}
.status-unknown{background:rgba(160,174,192,0.1);color:#718096;}
.result-details{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:24px;}
.detail-item{display:flex;flex-direction:column;gap:8px;}
.detail-label{font-size:14px;color:#718096;font-weight:500;}
.detail-value{font-size:16px;color:#1a202c;font-weight:600;}
.result-footer{display:flex;justify-content:space-between;align-items:center;padding-top:16px;border-top:1px solid rgba(226,232,240,0.8);font-size:14px;color:#718096;}
.result-actions{display:flex;gap:12px;margin-top:16px;}
.action-btn{display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;transition:all 0.2s ease;border:none;}
.report-btn{background:rgba(229,62,62,0.1);color:#e53e3e;}
.report-btn:hover{background:rgba(229,62,62,0.2);}
.edit-btn{background:rgba(66,153,225,0.1);color:#4299e1;}
.edit-btn:hover{background:rgba(66,153,225,0.2);}
.visit-btn{background:rgba(72,187,120,0.1);color:#38a169;}
.visit-btn:hover{background:rgba(72,187,120,0.2);}
.search-message{margin-top:24px;padding:24px;border-radius:12px;font-size:14px;line-height:1.5;}
.not-found{background:rgba(254,202,202,0.1);border:1px solid rgba(254,202,202,0.3);color:#c53030;}
.not-found-icon{font-size:24px;margin-bottom:8px;display:block;}
.not-found-title{font-weight:600;margin-bottom:4px;}
.footer{position:fixed;bottom:10px;left:50%;transform:translateX(-50%);display:flex;gap:24px;z-index:1000;}
.footer-link{color:#718096;text-decoration:none;font-size:14px;padding:8px 16px;border-radius:12px;transition:all 0.2s ease;background:rgba(255,255,255,0.1);}
.footer-link:hover{color:#1a202c;background:rgba(255,255,255,0.2);transform:translateY(-1px);}
.pending-notice{margin-top:16px;padding:16px;background:rgba(237,137,54,0.05);border:1px solid rgba(237,137,54,0.2);border-radius:8px;font-size:14px;color:#dd6b20;white-space:pre-wrap;}
@media(max-width:768px){
.header{padding:0 16px;}
.logo{font-size:18px;}
.search-title{font-size:28px;}
.search-subtitle{font-size:14px;}
.search-input{height:52px;font-size:16px;}
.sidebar{width:80%;right:-80%;padding:80px 20px 20px;}
.result-card{padding:24px;}
.result-details{grid-template-columns:1fr;gap:16px;}
.result-header{flex-direction:column;align-items:flex-start;gap:16px;}
.domain-info{gap:12px;}
.site-icon{width:50px;height:50px;}
.site-name{font-size:20px;}
.footer{bottom:6px;gap:16px;flex-wrap:wrap;justify-content:center;}
.footer-link{font-size:13px;padding:6px 12px;}
.main-container{padding:80px 16px 40px;}
.result-actions{justify-content:center;}
}
@media(max-width:480px){
.search-title{font-size:24px;}
.not-found{margin:20px 16px 0;padding:20px;}
.site-icon{width:44px;height:44px;}
.site-name{font-size:18px;}
}
.fade-in{animation:fadeIn 0.4s ease-out;}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
.skeleton{background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%);background-size:200% 100%;animation:loading 1.5s infinite;}
@keyframes loading{0%{background-position:200% 0;}100%{background-position:-200% 0;}}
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
<?php foreach(generateSidebarMenu()as$item):?>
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
<main class="main-container">
<?php if(!$showResult):?>
<div class="search-container fade-in">
<h1 class="search-title">备案信息查询</h1>
<p class="search-subtitle">输入域名或X备案号，快速查询网站备案信息</p>
<div class="search-box">
<form method="get" action="" style="display: contents;">
<input type="hidden" name="action" value="search">
<input type="text" name="keyword" class="search-input" placeholder="输入域名或X备案号查询网站" value="<?php echo$keyword;?>" autocomplete="off" autofocus>
<button type="submit" class="search-btn">
<i class="ri-search-line"></i>
</button>
</form>
</div>
</div>

<?php endif;?>
<?php if($showResult&&$searchResult):?>
<div class="result-container">
<div class="result-card">
<div class="result-header">
<div class="domain-info">
<?php if(!empty($searchResult['site_icon'])):?>
<img src="<?php echo$searchResult['site_icon'];?>" alt="网站图标" class="site-icon" onerror="this.src='http://xiaoxun.my/favicon.ico'">
<?php endif;?>
<div class="site-text-info">
<div class="site-name"><?php echo$searchResult['site_name'];?></div>
<div class="site-domain">
<a href="//<?php echo$searchResult['domain'];?>" target="_blank"><?php echo$searchResult['domain'];?></a>
</div>
</div>
</div>
<div class="result-status <?php echo getStatusClass($searchResult['status']);?>">
<i class="<?php echo getStatusIcon($searchResult['status']);?>"></i>
<?php echo$searchResult['status'];?>
</div>
</div>
<div class="result-details">
<div class="detail-item">
<span class="detail-label">网站名称</span>
<span class="detail-value"><?php echo$searchResult['site_name'];?></span>
</div>
<div class="detail-item">
<span class="detail-label">网站信息</span>
<span class="detail-value"><?php echo$searchResult['site_info'];?></span>
</div>
<div class="detail-item">
<span class="detail-label">备案号</span>
<span class="detail-value">XICP备<?php echo$searchResult['icp_number'];?>号</span>
</div>
<div class="detail-item">
<span class="detail-label">所有者</span>
<span class="detail-value"><?php echo$searchResult['owner'];?></span>
</div>
<div class="detail-item">
<span class="detail-label">最后更新时间</span>
<span class="detail-value"><?php echo$searchResult['update_time'];?></span>
</div>
</div>

<?php if($searchResult['status']==='审核中'):?>
<div class="pending-notice">请在贵站页脚上添加我们的备案信息 我们会在7个工作日内进行审核：
&lt;a href="http://xiaoxun.my/icp/?keyword=<?php echo$searchResult['icp_number'];?>" target="_blank"&gt;XICP备<?php echo$searchResult['icp_number'];?>号&lt;/a&gt;
<br>或者引入徽章代码：
&lt;a href="http://xiaoxun.my/icp/?keyword=<?php echo $searchResult['icp_number'];?>" target="_blank"&gt;&lt;img src="http://xiaoxun.my/icp/badge.php?number=<?php echo $searchResult['icp_number'];?>"&gt;&lt;/a&gt;
</div>
<?php endif;?>
<div class="result-actions">
<button class="action-btn report-btn">
<i class="ri-alarm-warning-line"></i>
举报
</button>
<button class="action-btn edit-btn">
<i class="ri-edit-line"></i>
修改
</button>
<a href="http://<?php echo$searchResult['domain'];?>" target="_blank" class="action-btn visit-btn">
<i class="ri-external-link-line"></i>
访问
</a>
</div>
</div>
</div>
<?php elseif($notFound):?>
<div class="search-message not-found">
<i class="not-found-icon ri-close-circle-line"></i>
<div class="not-found-title">未搜索到相关信息</div>
<div>抱歉，没有找到与 "<?php echo$keyword;?>" 相关的备案信息</div>
<div style="font-size:12px;margin-top:8px;opacity:0.7;">请检查输入的域名或X备案号是否正确</div>
</div>
<?php endif;?>
</main>
<footer class="footer">
<a href="?action=join" class="footer-link">加入X备</a>
<a href="?action=home" class="footer-link">查看主页</a>
</footer>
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

document.addEventListener('DOMContentLoaded',function(){
    const searchInput=document.querySelector('.search-input');
    const form=document.querySelector('form');
    if(searchInput&&form){
        searchInput.addEventListener('keypress',function(e){
            if(e.key==='Enter'){
                form.submit();
            }
        });
        searchInput.addEventListener('focus',function(){
            this.parentElement.classList.add('focused');
        });
        searchInput.addEventListener('blur',function(){
            this.parentElement.classList.remove('focused');
        });
    }
    
    setInterval(updateTimer,1000);
    updateTimer();
});
</script>
</body>
</html>