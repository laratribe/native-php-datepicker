<native:column class="p-4 gap-3">
    <native:laratribe-date-picker
        :value="$date"
        _change="onDateChange"
        _done="onDateDone"
        _cancel="onDateCancel"
        class="w-full"
    />
</native:column>
