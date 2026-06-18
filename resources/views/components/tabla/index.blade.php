<div class="lg:overflow-x-auto bg-transparent lg:bg-white lg:rounded-xl lg:shadow-sm lg:border lg:border-gray-200 mb-24">
    <table class="w-full text-left border-collapse block lg:table">
        <thead class="hidden lg:table-header-group">
            <tr class="bg-slate-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                {{ $head }}
            </tr>
        </thead>
        
        <tbody class="block lg:table-row-group lg:divide-y lg:divide-gray-100 bg-transparent lg:bg-white">
            {{ $slot }}
        </tbody>
    </table>

    @if(isset($pagination))
        <div class="p-4 border-t border-gray-100 bg-gray-50 lg:rounded-b-xl rounded-xl mt-4 lg:mt-0 shadow-sm lg:shadow-none">
            {{ $pagination }}
        </div>
    @endif
</div>