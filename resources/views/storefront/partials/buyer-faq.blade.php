<h2 id="buyer-faq" class="chapter-title">Booking questions</h2>
<div class="disclosure-set service-questions">
    @foreach (config('offers.buyer_faqs') as $question => $answer)
        <x-storefront.disclosure :question="$question"><p>{{ $answer }}</p></x-storefront.disclosure>
    @endforeach
</div>
