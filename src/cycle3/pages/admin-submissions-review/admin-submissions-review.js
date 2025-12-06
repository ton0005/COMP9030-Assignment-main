class AdminSubmissionsReviewController {
  constructor() {
    this.apiUrl = './admin-submissions-review.inc.php';
    this.submissions = [];
    this.isTableButton = false;
    this.bindFilterSearch();
    this.bindTableButtonActions();
    this.bindMultipleChoiceButtons();
    this.fetchSubmissions();
  }

  async fetchSubmissions() {
    try {
      const response = await fetch(this.apiUrl);
      const result = await response.json();

      if (result.success) {
        this.submissions = result.submissions || [];
        this.refreshTable();
      } else {
        alert('Error: ' + result.error);
      }
    } catch (error) {
      alert('Error: ' + error.message);
    }
  }

  bindFilterSearch() {
    const txtSearch = document.querySelector('.search-input');
    if (txtSearch) {
      txtSearch.addEventListener('input', (e) => {
        this.filter(e.target.value);
      });
    }

    const dropdown = document.querySelector('.search-select');
    if (dropdown) {
      dropdown.addEventListener('change', (e) => {
        this.filterByStatus(e.target.value);
      });
    }

    const btnSearch = document.querySelector('.search-button');
    if (btnSearch) {
      btnSearch.addEventListener('click', () => {
        const value = txtSearch ? txtSearch.value : '';
        this.filter(value);
      });
    }

    const checkbox = document.getElementById('select-all-checkbox');
    if (checkbox) {
      checkbox.addEventListener('change', (e) => {
        this.selectAll(e.target.checked);
      });
    }
  }

  bindTableButtonActions() {
    if (this.isTableButton) return;

    const tableContainer = document.querySelector('.table-container');
    if (!tableContainer) return;

    tableContainer.addEventListener('click', (e) => {
      const button = e.target.closest('button');
      if (!button) return;

      const row = button.closest('tr');
      if (!row) return;

      const submissionId = parseInt(row.dataset.submissionId);
      if (!submissionId || isNaN(submissionId)) return;

      if (button.classList.contains('btn-edit')) {
        this.onBtnClick(submissionId, 'edit');
      } else if (button.classList.contains('btn-accept')) {
        this.onBtnClick(submissionId, 'accept');
      } else if (button.classList.contains('btn-reject')) {
        this.onBtnClick(submissionId, 'reject');
      } else if (button.classList.contains('btn-delete-row')) {
        this.onBtnClick(submissionId, 'delete');
      }
    });

    this.isTableButton = true;
  }

  bindMultipleChoiceButtons() {
    const btnAcceptAll = document.querySelector('.btn-accept-all');
    const btnRejectAll = document.querySelector('.btn-reject-all');
    const btnDeleteAll = document.querySelector('.btn-delete-all');

    if (btnAcceptAll) {
      btnAcceptAll.addEventListener('click', () => {
        this.buttonAction('accept');
      });
    }

    if (btnRejectAll) {
      btnRejectAll.addEventListener('click', () => {
        this.buttonAction('reject');
      });
    }

    if (btnDeleteAll) {
      btnDeleteAll.addEventListener('click', () => {
        this.buttonAction('delete');
      });
    }
  }

  selectAll(checked) {
    const checkboxes = document.querySelectorAll('.row-checkbox');
    checkboxes.forEach((checkbox) => {
      checkbox.checked = checked;
    });
  }

  refreshTable() {
    const tbody = document.querySelector('tbody');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (this.submissions.length === 0) {
      tbody.innerHTML = `
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem;">
                        <p>No submissions found.</p>
                    </td>
                </tr>
            `;
      return;
    }

    this.submissions.forEach((submission) => {
      const row = this.createRow(submission);
      tbody.appendChild(row);
    });
  }

  createRow(submission) {
    const row = document.createElement('tr');
    row.dataset.submissionId = submission.submission_id;

    const date = new Date(submission.date_submitted).toLocaleDateString(
      'en-GB'
    );
    const tag = submission.role === 'Artist' ? 'artist' : 'general';
    const badge = this.getStatus(submission.approval_status);

    row.innerHTML = `
            <td><input type="checkbox" class="row-checkbox" data-id="${
              submission.submission_id
            }"/></td>
            <td>${submission.full_name || 'N/A'}</td>
            <td>Artwork #${submission.artwork_id}</td>
            <td>${date}</td>
            <td><span class="tag ${tag}">${submission.role}</span></td>
            <td>${badge}</td>
            <td class="actions">
                <button class="btn-small btn-edit btn-edit" data-id="${
                  submission.artwork_id
                }">Edit Artwork</button>
                <button class="btn-small btn-green btn-accept">Accept</button>
                <button class="btn-small btn-orange btn-reject">Reject</button>
                <button class="btn-small btn-red btn-delete-row">Delete</button>
            </td>
        `;
    return row;
  }

  getStatus(status) {
    const statusMap = {
      Pending: '<span class="status-badge status-pending">Pending</span>',
      Approved: '<span class="status-badge status-approved">Approved</span>',
      Rejected: '<span class="status-badge status-rejected">Rejected</span>',
    };
    return statusMap[status] || status;
  }

  async buttonAction(action) {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const selectedIds = Array.from(checkboxes).map((cb) =>
      parseInt(cb.dataset.id)
    );

    if (selectedIds.length === 0) {
      alert('Please select submission(s).');
      return;
    }

    const message = `Are you sure you want to ${action} ${selectedIds.length} selected submission(s)?`;

    if (confirm(message)) {
      switch (action) {
        case 'accept':
          await this.updateSubmissionStatus(selectedIds, 'accept');
          break;
        case 'suspend':
        case 'reject':
          await this.updateSubmissionStatus(selectedIds, 'reject');
          break;
        case 'delete':
          await this.deleteSubmissions(selectedIds);
          break;
      }
    }
  }

  async onBtnClick(submissionId, action) {
    const submission = this.submissions.find(
      (s) => s.submission_id === submissionId
    );

    if (!submission) {
      alert('Error: Submission not found');
      return;
    }

    switch (action) {
      case 'edit':
        window.location.href = `../submit-artwork/submit-artwork.php?id=${submission.submission_id}`;
        break;
      case 'accept':
        if (confirm(`Accept submission from ${submission.full_name}?`)) {
          await this.updateSubmissionStatus([submissionId], 'accept');
        }
        break;
      case 'reject':
        if (confirm(`Reject submission from ${submission.full_name}?`)) {
          await this.updateSubmissionStatus([submissionId], 'reject');
        }
        break;
      case 'delete':
        if (
          confirm(
            `Delete submission from ${submission.full_name}? This action cannot be undone.`
          )
        ) {
          await this.deleteSubmissions([submissionId]);
        }
        break;
    }
  }

  async updateSubmissionStatus(submissionIds, action) {
    try {
      const response = await fetch('admin-submissions-review.inc.php', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ submission_ids: submissionIds, action: action }),
      });

      const result = await response.json();

      if (result.success) {
        alert(result.message);
        await this.fetchSubmissions();
      } else {
        alert('Error: ' + (result.error || 'Failed to update submission(s)'));
      }
    } catch (error) {
      alert('Error: ' + error.message);
    }
  }

  async deleteSubmissions(submissionIds) {
    try {
      const response = await fetch('admin-submissions-review.inc.php', {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ submission_ids: submissionIds }),
      });

      const result = await response.json();

      if (result.success) {
        alert(result.message);
        await this.fetchSubmissions();
      } else {
        alert('Error: ' + (result.error || 'Failed to delete submission(s)'));
      }
    } catch (error) {
      alert('Error: ' + error.message);
    }
  }

  showDetails(submission) {
    const submissionDate = new Date(
      submission.date_submitted
    ).toLocaleDateString('en-GB');
    alert(`
            Submission Details:
            Submitter: ${submission.full_name}
            Email: ${submission.email}
            Role: ${submission.role}
            Artwork ID: ${submission.artwork_id}
            Submission Status: ${submission.submission_status}
            Approval Status: ${submission.approval_status}
            Date Submitted: ${submissionDate}
            `);
  }

  filter(searchText) {
    const tbody = document.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr[data-submission-id]');
    const query = searchText.toLowerCase().trim();
    let visibleCount = 0;

    rows.forEach((row) => {
      const cells = row.querySelectorAll('td');
      const text = [cells[1], cells[2], cells[3]]
        .map((cell) => cell.textContent.toLowerCase())
        .join(' ');

      if (query === '' || text.includes(query)) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    const noResultsRow = tbody.querySelector('.no-results-row');
    if (noResultsRow) noResultsRow.remove();

    if (visibleCount === 0 && query !== '') {
      tbody.insertAdjacentHTML(
        'beforeend',
        `
                <tr class="no-results-row">
                    <td colspan="7" style="text-align: center; padding: 2rem; color: #666;">
                        No submissions found matching "${this.escapeHtml(
                          searchText
                        )}"
                    </td>
                </tr>
            `
      );
    }
  }

  filterByStatus(status) {
    const tbody = document.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr[data-submission-id]');

    if (status === 'Status') {
      rows.forEach((row) => (row.style.display = ''));
      const txtSearch = document.querySelector('.search-input');
      if (txtSearch) txtSearch.value = '';
      const noResultsRow = tbody.querySelector('.no-results-row');
      if (noResultsRow) noResultsRow.remove();
      return;
    }

    rows.forEach((row) => {
      const statusText = row.querySelectorAll('td')[5].textContent.trim();
      row.style.display = statusText.includes(status) ? '' : 'none';
    });

    const noResultsRow = tbody.querySelector('.no-results-row');
    if (noResultsRow) noResultsRow.remove();
  }

  escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }
}

let submissionManager;

document.addEventListener('DOMContentLoaded', () => {
  submissionManager = new AdminSubmissionsReviewController();
});
