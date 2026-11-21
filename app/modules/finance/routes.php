<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

use MUCRM\engine\support\facades\uri;
use MUCRM\http\middlewares\admin_auth;
use MUCRM\modules\finance\handlers\admin\category_handler;
use MUCRM\modules\finance\handlers\admin\entry_handler;
use MUCRM\modules\finance\handlers\admin\finance_handler;

uri::group(['prefix' => 'admin/finance', 'middleware' => [admin_auth::class]], function () {
    uri::get('/', finance_handler::class)->name('admin.finance');
    uri::get('/revenues', [finance_handler::class, 'revenues'])->name('admin.finance.revenues');
    uri::get('/expenses', [finance_handler::class, 'expenses'])->name('admin.finance.expenses');
    uri::get('/history', [finance_handler::class, 'history'])->name('admin.finance.history');
    uri::get('/reports', [finance_handler::class, 'reports'])->name('admin.finance.reports');
    uri::get('/export/csv', [finance_handler::class, 'export_csv'])->name('admin.finance.export.csv');
    uri::get('/export/pdf', [finance_handler::class, 'export_pdf'])->name('admin.finance.export.pdf');
    uri::patch('/toggle-plugin', [finance_handler::class, 'toggle_plugin'])->name('admin.finance.toggle.plugin');

    uri::get('/entries/income/create', [entry_handler::class, 'create_income'])->name('admin.finance.income.create');
    uri::get('/entries/expense/create', [entry_handler::class, 'create_expense'])->name('admin.finance.expense.create');
    uri::get('/entries/{entry:id}/edit', [entry_handler::class, 'edit'])->name('admin.finance.entries.edit');
    uri::post('/entries', [entry_handler::class, 'store'])->name('admin.finance.entries.store');
    uri::put('/entries/{entry:id}', [entry_handler::class, 'update'])->name('admin.finance.entries.update');
    uri::put('/entries/{entry:id}/paid', [entry_handler::class, 'mark_paid'])->name('admin.finance.entries.paid');
    uri::delete('/entries/{entry:id}', [entry_handler::class, 'delete'])->name('admin.finance.entries.delete');

    uri::get('/categories', category_handler::class)->name('admin.finance.categories');
    uri::post('/categories', [category_handler::class, 'store'])->name('admin.finance.categories.store');
    uri::delete('/categories/{category:id}', [category_handler::class, 'delete'])->name('admin.finance.categories.delete');
});
