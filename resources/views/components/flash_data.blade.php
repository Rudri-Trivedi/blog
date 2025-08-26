@if(session()->has('success'))
    <div class="bg-green-100 text-green-700 p-3" role="'alert">
        A Simple Primary alert—check it out!
    </div>
@endif

@if(session()->has('danger'))
    <div class="bg-red-100 text-red-700 p-3" role="'alert">
        A Simple Danger alert—check it out!
    </div>
@endif

@if(session()->has('warning'))
    <div class="bg-yellow-100 text-yellow-700 p-3" role="'alert">
        A Simple Warning alert—check it out!
    </div>
@endif