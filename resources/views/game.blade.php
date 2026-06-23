@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Game Mengetik</h1>
    <p>Ketikan kata-kata berikut secepat mungkin:</p>

    <ul id="word-list">
        @foreach($words as $word)
            <li>{{ $word->word }}</li>
        @endforeach
    </ul>

    <input type="text" id="typed-word" placeholder="Ketik di sini">
    <p>Skor: <span id="score">0</span></p>

    <form id="score-form" method="POST" action="{{ route('submit') }}">
        @csrf
        <input type="hidden" name="score" id="final-score">
        <button type="submit" style="display:none;" id="submit-btn">Simpan Skor</button>
    </form>
</div>

<script>
    const words = Array.from(document.querySelectorAll('#word-list li')).map(el => el.textContent);
    const input = document.getElementById('typed-word');
    const scoreSpan = document.getElementById('score');
    const finalScore = document.getElementById('final-score');
    const submitBtn = document.getElementById('submit-btn');

    let score = 0;
    let currentIndex = 0;

    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (input.value.trim() === words[currentIndex]) {
                score++;
                scoreSpan.textContent = score;
            }
            input.value = '';
            currentIndex++;

            if (currentIndex >= words.length) {
                finalScore.value = score;
                submitBtn.click();
            }
        }
    });
</script>
@endsection
