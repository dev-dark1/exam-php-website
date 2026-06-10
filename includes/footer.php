    </main>
    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> Systeme de Vote Electronique. Application PHP/MySQL securisee.</p>
    </footer>

    <div class="modal-backdrop" id="confirmModal" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
            <h2 id="confirmTitle">Confirmation du vote</h2>
            <p id="confirmMessage">Etes-vous sur de vouloir voter ?</p>
            <div class="modal-actions">
                <button class="btn btn-dark" type="button" id="cancelVote">Annuler</button>
                <button class="btn btn-primary" type="button" id="confirmVote">Confirmer</button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
