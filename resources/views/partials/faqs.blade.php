@if(count(faqs()) > 0)
 <div class="my-8 w-full max-w-5xl mx-auto">
    <h2 class="text-2xl font-semibold text-gray-900 text-center mb-4">Frequently Asked Questions</h2>

    <div class="bg-white rounded shadow-md">
        @foreach(faqs() as $faq)
        <div class="border-b border-gray-200">
            <button class="w-full text-left py-4 px-6 text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring"
                id="faq{{$loop->index}}" onclick="toggleFAQ({{$loop->index}})">
                <span class="flex justify-between items-center">
                    <span><b>{{$faq->heading ?? null}}</b></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform rotate-180" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </button>
            <div id="answer{{$loop->index}}" class="hidden px-6 pb-4">
                <p class="text-md text-gray-700">{{$faq->text ?? null}}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
<script>
    function toggleFAQ(index) {
        const answerElement = document.getElementById('answer' + index);
        const isHidden = answerElement.classList.contains('hidden');

        // Toggle the visibility of the answer
        if (isHidden) {
            answerElement.classList.remove('hidden');
        } else {
            answerElement.classList.add('hidden');
        }
    }
</script>
