            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteItem(id, type) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                // Create a form element
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = type + '.php';
                
                // Create and append the ID input
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = id;
                form.appendChild(idInput);
                
                // Create and append the action input
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete';
                form.appendChild(actionInput);
                
                // Add CSRF token if available
                const token = document.querySelector('meta[name="csrf-token"]');
                if (token) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = token.getAttribute('content');
                    form.appendChild(csrfInput);
                }
                
                // Append form to body and submit
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
