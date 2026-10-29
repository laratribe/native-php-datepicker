<native:column class="p-4 gap-3">
    <native:laratribe-date-picker
        :value="$date"
        on-change="onDateChange"
        on-done="onDateDone"
        on-cancel="onDateCancel"
        class="w-full"
    />
</native:column>
