from rest_framework.routers import DefaultRouter

from .views import (
    IntrantViewSet,
    StockViewSet,
    MouvementStockViewSet,
)

router = DefaultRouter()

router.register(r"intrants", IntrantViewSet, basename="intrant")
router.register(r"stocks", StockViewSet, basename="stock")
router.register(
    r"mouvements-stock",
    MouvementStockViewSet,
    basename="mouvement-stock",
)

urlpatterns = router.urls
