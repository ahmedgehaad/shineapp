@if(session('success'))
<div class="flash-msg flash-success" id="flashMsg">
    <i data-lucide="check-circle" style="width:18px;height:18px;stroke:currentColor;flex:none"></i>
    <span>{{ session('success') }}</span>
    <button onclick="this.closest('.flash-msg').remove()" style="background:none;border:none;cursor:pointer;color:inherit;padding:4px;margin-right:auto">&times;</button>
</div>
@endif
@if(session('error'))
<div class="flash-msg flash-error" id="flashMsg">
    <i data-lucide="alert-circle" style="width:18px;height:18px;stroke:currentColor;flex:none"></i>
    <span>{{ session('error') }}</span>
    <button onclick="this.closest('.flash-msg').remove()" style="background:none;border:none;cursor:pointer;color:inherit;padding:4px;margin-right:auto">&times;</button>
</div>
@endif
