
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            Monitoring Alokasi Nomor Agenda Harian
        </h3>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">No.</th>
                        <th>Tanggal Agenda</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Nomor Awal</th>
                        <th class="text-center">Nomor Akhir</th>
                        <th class="text-center">Total Alokasi</th>
                        <th class="text-center">Terpakai</th>
                        <th class="text-center">Tersedia</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($dailySequences)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data agenda daily sequence.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dailySequences as $index => $sequence): ?>
                            <tr>
                                <td class="text-center">
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        date('d-m-Y', strtotime($sequence['agenda_date']))
                                    ) ?>
                                </td>

                                <td class="text-center">
                                    <?php if ($sequence['status'] === 'active'): ?>
                                        <span class="badge text-bg-success">
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">
                                            Closed
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <?= number_format((int) $sequence['start_number'], 0, ',', '.') ?>
                                </td>

                                <td class="text-center">
                                    <?= $sequence['end_number'] !== null
                                        ? number_format((int) $sequence['end_number'], 0, ',', '.')
                                        : '-' ?>
                                </td>

                                <td class="text-center">
                                    <?= number_format((int) $sequence['total_allocation'], 0, ',', '.') ?>
                                </td>

                                <td class="text-center">
                                    <?= number_format((int) $sequence['used_count'], 0, ',', '.') ?>
                                </td>

                                <td class="text-center">
                                    <?= number_format((int) $sequence['reserved_count'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
