        </main>
        <!-- End Main Content -->

        <footer class="bg-white border-t p-4 text-center text-sm text-gray-500">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['site_name']); ?>. All rights reserved.
            <div class="mt-2 text-xs text-gray-400">
                Developed by <a href="https://bengalbyte.com" target="_blank" class="hover:text-blue-600 font-semibold">Bengal Byte</a> | 
                Email: <a href="mailto:info@bengalbyte.com" class="hover:text-blue-600">info@bengalbyte.com</a>, 
                <a href="mailto:support@bengalbyte.com" class="hover:text-blue-600">support@bengalbyte.com</a>
            </div>
        </footer>

    </div>
    <!-- End Content Wrapper -->

</div>
<!-- End Main Wrapper -->

<script>
    // Sidebar Toggle Logic
    const toggleBtn = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
             sidebar.classList.toggle('hidden');
             sidebar.classList.toggle('block');
             sidebar.classList.toggle('absolute');
             sidebar.classList.toggle('left-0');
             sidebar.classList.toggle('top-0');
             sidebar.classList.toggle('shadow-xl');
             sidebar.classList.toggle('z-50');
             sidebar.classList.toggle('h-full');
        });
    }
</script>
</body>
</html>
