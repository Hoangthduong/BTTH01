<?php
// Đọc file Quiz.txt
$quizFile = 'Quiz.txt';
$quizContent = file_get_contents($quizFile);

// Tách các câu hỏi theo double line break
$questionsRaw = preg_split("/\r?\n\r?\n/", trim($quizContent));

$questions = [];

foreach ($questionsRaw as $qRaw) {
    $lines = explode("\n", trim($qRaw));
    $questionText = array_shift($lines); // Dòng đầu là câu hỏi
    $options = [];
    $answer = '';

    foreach ($lines as $line) {
        if (stripos($line, 'ANSWER:') !== false) {
            $answer = trim(str_ireplace('ANSWER:', '', $line));
        } else {
            $options[] = trim($line);
        }
    }

    $questions[] = [
        'question' => $questionText,
        'options' => $options,
        'answer' => $answer
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quiz Trắc Nghiệm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .question { margin-bottom: 20px; padding: 10px; border: 1px solid #ccc; }
        .options label { display: block; margin: 5px 0; }
    </style>
</head>
<body>
    <h1>Bài thi trắc nghiệm</h1>
    <form method="post">
        <?php foreach($questions as $index => $q): ?>
            <div class="question">
                <strong><?php echo ($index+1) . '. ' . $q['question']; ?></strong>
                <div class="options">
                    <?php foreach($q['options'] as $option): 
                        $optLetter = substr($option, 0, 1);
                        $optText = substr($option, 3); // bỏ 'A. '
                    ?>
                        <label>
                            <input type="radio" name="q<?php echo $index; ?>" value="<?php echo $optLetter; ?>">
                            <?php echo $option; ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <button type="submit">Nộp bài</button>
    </form>

    <?php
    // Xử lý submit form
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<h2>Kết quả:</h2>";
        $score = 0;
        foreach ($questions as $i => $q) {
            $userAns = $_POST['q'.$i] ?? '';
            $correct = $q['answer'];
            echo "<p>Câu " . ($i+1) . ": ";
            if ($userAns == $correct) {
                echo "Đúng ✅";
                $score++;
            } else {
                echo "Sai ❌ (Đáp án: $correct)";
            }
            echo "</p>";
        }
        echo "<p><strong>Tổng điểm: $score / " . count($questions) . "</strong></p>";
    }
    ?>
</body>
</html>
