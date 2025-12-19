<?php
session_start();

// 设置验证码参数
$width = 130;
$height = 60;
$length = 4;

// 自定义字体文件路径
$fontPath = __DIR__ . '/ziti.ttf'; // 确保 ziti.ttf 存在于该路径

// 检查字体文件是否存在
if (!file_exists($fontPath)) {
    die('字体文件未找到。请确保 ziti.ttf 存在于指定路径。');
}

// 生成随机字符串
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < $length; $i++) {
    $code .= $chars[mt_rand(0, strlen($chars) - 1)];
}

// 存储验证码
$_SESSION['captcha'] = $code;
$_SESSION['captcha_time'] = time();

// 创建图像
$image = imagecreatetruecolor($width, $height);

// 设置颜色
$bgColor = imagecolorallocate($image, 245, 245, 245);
// 填充背景
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// 添加背景干扰元素（先于文字）
for ($i = 0; $i < 3; $i++) {
    $color = imagecolorallocatealpha($image, mt_rand(150, 220), mt_rand(150, 220), mt_rand(150, 220), 60);
    imagefilledellipse($image, mt_rand(0, $width), mt_rand(0, $height), mt_rand(30, 60), mt_rand(30, 60), $color);
}

// 添加噪点（适量）
for ($i = 0; $i < 80; $i++) {
    $color = imagecolorallocatealpha($image, mt_rand(100, 200), mt_rand(100, 200), mt_rand(100, 200), 50);
    imagesetpixel($image, mt_rand(0, $width), mt_rand(0, $height), $color);
}

// 设置字体大小
$fontSize = 21;

// 计算起始x位置
$x = 23; // 左边距
$y = (int)(($height + $fontSize) / 2); // 基线位置，调整以使文本垂直居中

// 更精确的逐个字符定位方法（推荐）
$currentX = $x;
for ($i = 0; $i < $length; $i++) {
    $char = $code[$i];
    $charColor = imagecolorallocate($image, mt_rand(0, 80), mt_rand(0, 80), mt_rand(0, 80));
    imagettftext($image, $fontSize, 0, $currentX, $y, $charColor, $fontPath, $char);
    // 获取当前字符的边界框以计算下一个字符的位置
    $charBbox = imagettfbbox($fontSize, 0, $fontPath, $char);
    if ($charBbox === false) {
        // 如果无法获取边界框，假设一个默认宽度
        $currentX += $fontSize / 2;
    } else {
        $charWidth = $charBbox[2] - $charBbox[0];
        $currentX += $charWidth;
    }
}

// 添加前景干扰元素（覆盖在文字上）
for ($i = 0; $i < 8; $i++) {
    $color = imagecolorallocatealpha($image, mt_rand(150, 220), mt_rand(150, 220), mt_rand(150, 220), 50);
    imageline($image, mt_rand(0, $width/2), mt_rand(0, $height), 
             mt_rand($width/2, $width), mt_rand(0, $height), $color);
}

// 添加轻微扭曲
$image = distortImage($image, 2.5);

// 输出图像
header('Content-Type: image/png');
header('Cache-Control: no-cache, must-revalidate');
imagepng($image);
imagedestroy($image);

// 图像扭曲函数
function distortImage($image, $amplitude = 3) {
    $width = imagesx($image);
    $height = imagesy($image);
    
    $newImage = imagecreatetruecolor($width, $height);
    imagefilledrectangle($newImage, 0, 0, $width, $height, 
                        imagecolorallocate($newImage, 245, 245, 245)); // 与原背景相近的颜色
    
    for ($x = 0; $x < $width; $x++) {
        for ($y = 0; $y < $height; $y++) {
            $newY = $y + sin($x / 10) * $amplitude;
            
            if ($newY >= 0 && $newY < $height) {
                $color = imagecolorat($image, $x, $y);
                imagesetpixel($newImage, $x, $newY, $color);
            } else {
                // 如果扭曲后的Y超出范围，可以选择不设置颜色或设置为背景色
                // 这里选择不设置，即透明或背景色
            }
        }
    }
    
    imagedestroy($image);
    return $newImage;
}
?>
