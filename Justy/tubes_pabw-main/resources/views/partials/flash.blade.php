@if(session('success'))
    <div class="flash flash-success" role="alert">
        <button type="button" class="flash-close" aria-label="Close">&times;</button>
        <div class="flash-message">{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="flash flash-error" role="alert">
        <button type="button" class="flash-close" aria-label="Close">&times;</button>
        <div class="flash-message">{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="flash flash-error" role="alert">
        <button type="button" class="flash-close" aria-label="Close">&times;</button>
        <div class="flash-message">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<script>
    (function(){
        function hide(el){
            el.classList.add('flash-hide');
            setTimeout(function(){ el.remove(); }, 350);
        }

        document.addEventListener('click', function(e){
            if (e.target.matches('.flash-close')){
                var p = e.target.closest('.flash');
                if (p) hide(p);
            }
        });

        // Auto-dismiss success messages after 4s
        document.addEventListener('DOMContentLoaded', function(){
            var s = document.querySelectorAll('.flash-success');
            s.forEach(function(el){ setTimeout(function(){ hide(el); }, 4000); });
        });
    })();
</script>