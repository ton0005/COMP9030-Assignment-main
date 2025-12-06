const data = [ // dummy data
    {
        id: 1,
        title: "Adventure Story",
        artist: "Musharof Chowdhury",
        artworkCount: 15,
        submissionDate: "15/09/2025",
        categoryTags: "Traditional",
        tagClass: "artist",
        flags: 2,
        status: "pending"
    },
    {
        id: 2,
        title: "Aboriginal Art",
        artist: "Alex Semuyel",
        artworkCount: 42,
        submissionDate: "14/09/2025",
        categoryTags: "Contemporary",
        tagClass: "general",
        flags: 1,
        status: "pending"
    }
];

class AdminSubmissionsReviewController {
    constructor() {
        this.submissions = data;
        this.init();
    }

    init() {
        this.bindActionButtons();
        this.reloadList();
    }

    bindActionButtons() {
        const acceptAllBtn = document.querySelector('.btn-green');
        const suspendAllBtn = document.querySelector('.btn-orange');
        const deleteAllBtn = document.querySelector('.btn-red');

        if (acceptAllBtn) {
            acceptAllBtn.addEventListener('click', () => {
                this.buttonAction('accept');
            });
        }

        if (suspendAllBtn) {
            suspendAllBtn.addEventListener('click', () => {
                this.buttonAction('suspend');
            });
        }

        if (deleteAllBtn) {
            deleteAllBtn.addEventListener('click', () => {
                this.buttonAction('delete');
            });
        }
    }

    reloadList() {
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

        this.submissions.forEach(submission => {
            const row = this.generateRow(submission);
            tbody.appendChild(row);
        });
    }

    generateRow(submission) {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="checkbox" class="row-checkbox"/></td>
            <td>${submission.artist}</td>
            <td>${submission.title}</td>
            <td>${submission.artworkCount}</td>
            <td><span class="tag ${submission.tagClass}">${submission.categoryTags}</span></td>
            <td>${submission.flags}</td>
            <td class="actions">
                <button class="btn-small btn-green" onclick="submissionManager.handleAction(${submission.id}, 'accept')">Accept</button>
                <button class="btn-small btn-orange" onclick="submissionManager.handleAction(${submission.id}, 'reject')">Suspend</button>
                <button class="btn-small btn-red" onclick="submissionManager.handleAction(${submission.id}, 'view')">Delete</button>
            </td>
        `;
        return row;
    }

    buttonAction(action) {
        const selectedSubmissions = this.submissions.length;

        if (selectedSubmissions === 0) {
            alert('No submissions to process.');
            return;
        }

        const confirmMessage = `Are you sure you want to ${action} ${selectedSubmissions} submission(s)?`;

        if (confirm(confirmMessage)) {
            this.submissions.forEach(submission => {
                switch (action) {
                    case 'accept':
                        submission.status = 'approved';
                        break;
                    case 'suspend':
                        submission.status = 'suspended';
                        break;
                    case 'delete':
                        const index = this.submissions.findIndex(s => s.id === submission.id);
                        if (index > -1) {
                            this.submissions.splice(index, 1);
                        }
                        break;
                }
            });

            if (action === 'delete') {
                this.submissions = [];
            }

            this.reloadList();
            alert(`Bulk ${action} completed successfully.`);
        }
    }

    handleAction(submissionId, action) {
        const submission = this.submissions.find(s => s.id === submissionId);
        if (!submission) return;

        switch (action) {
            case 'accept':
                submission.status = 'approved';
                alert(`Submission "${submission.title}" has been accepted.`);
                break;
            case 'reject':
                submission.status = 'rejected';
                alert(`Submission "${submission.title}" has been rejected.`);
                break;
            case 'view':
                this.showDetails(submission);
                break;
        }

        this.reloadList();
    }

    showDetails(submission) {
        alert(`
            Submission Details:
            Title: ${submission.title}
            Artist: ${submission.artist}
            Artwork: ${submission.artworkCount}
            Category: ${submission.categoryTags}
            Flags: ${submission.flags}
            Status: ${submission.status}
            Submitted: ${submission.submissionDate}
            `);
    }
}

let submissionManager;

document.addEventListener('DOMContentLoaded', () => {
    submissionManager = new AdminSubmissionsReviewController();
});