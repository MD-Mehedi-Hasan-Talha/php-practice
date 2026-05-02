<?php
/**
 * Get practice files from the directory
 * Reads PHP files and sorts them by date (descending)
 */
function getPracticeFiles() {
    $currentDir = __DIR__;
    $files = glob($currentDir . '/*.php');
    $practiceFiles = [];
    
    foreach ($files as $file) {
        $filename = basename($file);
        
        // Skip index.php file
        if ($filename === 'index.php') {
            continue;
        }
        
        // Try to extract date from filename (format: d-m-Y.php)
        $dateMatch = [];
        $dateFromName = null;
        
        if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})\.php$/', $filename, $dateMatch)) {
            // Parse date from filename
            $day = $dateMatch[1];
            $month = $dateMatch[2];
            $year = $dateMatch[3];
            $dateFromName = mktime(0, 0, 0, $month, $day, $year);
        }
        
        // Use file's modification time as fallback
        $fileTime = filemtime($file);
        $displayDate = $dateFromName !== null ? $dateFromName : $fileTime;
        
        $practiceFiles[] = [
            'filename' => $filename,
            'displayName' => $dateFromName !== null ? formatDateInBengali($dateMatch[3], $dateMatch[2], $dateMatch[1]) : $filename,
            'timestamp' => $displayDate,
            'fileTime' => $fileTime
        ];
    }
    
    // Sort by timestamp in descending order (newest first)
    usort($practiceFiles, function ($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });
    
    return $practiceFiles;
}

/**
 * Convert English numerals to Bengali numerals
 */
function convertToBengaliNumerals($number) {
    $bengaliNumerals = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($englishDigits, $bengaliNumerals, (string)$number);
}

/**
 * Convert date to Bengali format
 */
function formatDateInBengali($year, $month, $day) {
    $bengaliMonths = [
        '01' => 'জানু', '02' => 'ফেব', '03' => 'মার্চ', '04' => 'এপ্রিল',
        '05' => 'মে', '06' => 'জুন', '07' => 'জুলাই', '08' => 'আগ',
        '09' => 'সেপ্ট', '10' => 'অক্টো', '11' => 'নভে', '12' => 'ডিসে'
    ];
    
    $engDay = (int)$day;
    $engMonth = str_pad($month, 2, '0', STR_PAD_LEFT);
    $engYear = (int)$year;
    
    // Convert to Bengali numerals
    $bengaliDay = convertToBengaliNumerals($engDay);
    $bengaliYear = convertToBengaliNumerals($engYear);
    
    // Return formatted date string
    return $bengaliDay . ' ' . $bengaliMonths[$engMonth] . ' ' . $bengaliYear;
}

$practiceFiles = getPracticeFiles();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Practice Hub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .introduction {
            background: #f8f9fa;
            padding: 20px;
            border-left: 4px solid #667eea;
            border-radius: 5px;
            margin-bottom: 40px;
            line-height: 1.8;
            color: #333;
        }

        .introduction h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.5em;
        }

        .introduction p {
            margin-bottom: 10px;
        }

        .practice-files {
            margin-top: 40px;
        }

        .practice-files h2 {
            color: #333;
            margin-bottom: 25px;
            font-size: 1.5em;
            display: flex;
            align-items: center;
        }

        .practice-files h2:before {
            content: "📝";
            margin-right: 10px;
        }

        .file-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .file-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .file-card:hover {
            border-color: #667eea;
            background: #f8f9ff;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .file-card-icon {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .file-card-name {
            font-weight: 600;
            font-size: 1.1em;
            margin-bottom: 5px;
            color: #667eea;
        }

        .file-card-date {
            font-size: 0.9em;
            color: #999;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #999;
            font-style: italic;
        }

        footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 0.9em;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 PHP Practice Hub</h1>
            <p>আমার PHP শেখার যাত্রা</p>
        </div>

        <div class="content">
            <div class="introduction">
                <h2>স্বাগতম! 👋</h2>
                <p>এটি আমার PHP প্র্যাকটিস স্টাডিও। এখানে আমি নিয়মিত PHP শিখছি এবং বিভিন্ন ধারণা নিয়ে পরীক্ষা করছি।</p>
                <p>প্রতিটি প্রাকটিস ফাইল একটি নির্দিষ্ট তারিখে তৈরি করা হয়েছে। নীচে সকল প্রাকটিস ফাইলের লিস্ট রয়েছে। যেকোনো একটিতে ক্লিক করে দেখে নিন।</p>
                <p><strong>শেখার বিষয়:</strong> ডেটা টাইপ, ভেরিয়েবল, লুপ, কন্ডিশনাল, ফাংশন, এবং আরও অনেক কিছু!</p>
            </div>

            <div class="practice-files">
                <h2>প্রাকটিস ফাইলসমূহ</h2>
                <div class="file-list">
                    <?php if (count($practiceFiles) > 0): ?>
                        <?php foreach ($practiceFiles as $file): ?>
                            <a href="<?php echo htmlspecialchars($file['filename']); ?>" class="file-card">
                                <div class="file-card-icon">📄</div>
                                <div class="file-card-name"><?php echo htmlspecialchars($file['displayName']); ?></div>
                                <div class="file-card-date"><?php echo htmlspecialchars($file['filename']); ?></div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-message">কোনো প্রাকটিস ফাইল পাওয়া যায়নি।</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <footer>
            <p>💡 নতুন প্রাকটিস ফাইল যোগ হবে শীঘ্রই... যাত্রা অব্যাহত রয়েছে! ✨</p>
        </footer>
    </div>
</body>
</html>
