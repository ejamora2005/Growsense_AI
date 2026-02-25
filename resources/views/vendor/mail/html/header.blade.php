@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('images/logo.png') }}" class="logo" alt="{{ config('app.name', 'GrowSense AI') }} Logo">
<span class="brand-title">{{ config('app.name', 'GrowSense AI') }}</span>
</a>
</td>
</tr>
