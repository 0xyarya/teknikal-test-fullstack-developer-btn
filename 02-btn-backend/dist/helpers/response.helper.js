export const sendResponse = (res, status, message, data = null) => {
    return res.status(status).json({
        status: status < 400 ? "success" : "error",
        message: message,
        ...(data && { data }) // Hanya tampil jika data ada
    });
};
//# sourceMappingURL=response.helper.js.map